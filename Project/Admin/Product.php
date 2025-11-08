<?php
session_start();
include("Head.php");
include("../Assets/Connection/Connection.php");
// Initialize variables
$productId = "";
$productName = "";
$productDetail = "";
$brandId = "";
$categoryId = "";
$subcategoryId = "";
$productPhoto = "";

/* -------------------------------------
   INSERT Product
-------------------------------------- */
if (isset($_POST['btn_submit'])) {
    $productName = $_POST['txt_name'];
    $productDetail = $_POST['txt_details'];
    $brandId = $_POST['sel_brand'];
    $categoryId = $_POST['sel_category'];
    $subcategoryId = $_POST['sel_subcategory'];
    $hiddenId = $_POST['txt_hidden'];

    // handle product photo only for new insert
    $photoPath     = $_FILES['photo']['name'];
    $tempPhoto = $_FILES['photo']['tmp_name'];
    move_uploaded_file($tempPhoto, "../Assets/Files/Product/" . $photoPath);

    // ✅ If new record (no hiddenId)
    if ($hiddenId == "") {

        $insQry = "INSERT INTO tbl_product(product_name, product_details, brand_id, subcategory_id, admin_id, product_photo)
                   VALUES('$productName', '$productDetail', '$brandId', '$subcategoryId', '".$_SESSION['aid']."', '$photoPath')";
        if ($Con->query($insQry)) {
            echo "<script>alert('✅ Product Added Successfully');window.location='Product.php';</script>";
        }
    } 
    // ✅ If updating (do not update photo)
    else {
        $updQry = "UPDATE tbl_product SET 
                    product_name='$productName',
                    product_details='$productDetail',
                    brand_id='$brandId',
                    subcategory_id='$subcategoryId'
                   WHERE product_id='$hiddenId'";
        if ($Con->query($updQry)) {
            echo "<script>alert('✅ Product Updated (Photo Unchanged)');window.location='Product.php';</script>";
        }
    }
}

/* -------------------------------------
   DELETE Product
-------------------------------------- */
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_product WHERE product_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('🗑️ Product Deleted Successfully');window.location='Product.php';</script>";
        exit();
    }
}

/* -------------------------------------
   EDIT Product - fetch data for form
-------------------------------------- */
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_product p 
               INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id 
               WHERE p.product_id='" . $_GET['eid'] . "'";
    $res = $Con->query($selQry);
    if ($data = $res->fetch_assoc()) {
        $productId = $data['product_id'];
        $productName = $data['product_name'];
        $productDetail = $data['product_details'];
        $brandId = $data['brand_id'];
        $categoryId = $data['category_id'];
        $subcategoryId = $data['subcategory_id'];
        $productPhoto = $data['product_photo'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Product Management</title>

<style>
body {
  font-family: Poppins, sans-serif;
  background: #f5faff;
}
h3 {
  text-align: center;
  color: #333;
}
.card {
  width: 90%;
  max-width: 900px;
  background: #fff;
  margin: 20px auto;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  padding: 10px;
  border-bottom: 1px solid #ddd;
  font-size: 14px;
}
th {
  background: #2196f3;
  color: #fff;
  text-align: center;
}
input, textarea, select {
  width: 100%;
  padding: 8px;
  border-radius: 8px;
  border: 1px solid #ccc;
}
input[type="submit"], input[type="reset"] {
  width: 120px;
  margin: 10px;
  background: #2196f3;
  color: white;
  border: none;
  cursor: pointer;
  border-radius: 8px;
}
input[type="reset"] {
  background: #999;
}
img {
  border-radius: 10px;
  object-fit: cover;
  transition: transform 0.2s;
}
img:hover {
  transform: scale(1.1);
}
</style>
</head>
<body>

<h3>🛒 Product Registration</h3>
<div class="card">
<form method="post" enctype="multipart/form-data">
  <table>
    <tr>
      <td>Product Name</td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $productId; ?>">
        <input type="text" name="txt_name" required value="<?php echo $productName; ?>">
      </td>
    </tr>

    <tr>
      <td>Product Details</td>
      <td>
        <textarea name="txt_details" required><?php echo $productDetail; ?></textarea>
      </td>
    </tr>

    <tr>
      <td>Brand</td>
      <td>
        <select name="sel_brand" required>
          <option value="">-- Select Brand --</option>
          <?php
          $brandRes = $Con->query("SELECT * FROM tbl_brand");
          while ($b = $brandRes->fetch_assoc()) {
            $sel = ($brandId == $b['brand_id']) ? "selected" : "";
            echo "<option value='{$b['brand_id']}' $sel>{$b['brand_name']}</option>";
          }
          ?>
        </select>
      </td>
    </tr>

    <tr>
      <td>Category</td>
      <td>
        <select name="sel_category" id="sel_category" onchange="getSubcategory(this.value)" required>
          <option value="">-- Select Category --</option>
          <?php
          $catRes = $Con->query("SELECT * FROM tbl_category");
          while ($c = $catRes->fetch_assoc()) {
            $sel = ($categoryId == $c['category_id']) ? "selected" : "";
            echo "<option value='{$c['category_id']}' $sel>{$c['category_name']}</option>";
          }
          ?>
        </select>
      </td>
    </tr>

    <tr>
      <td>Subcategory</td>
      <td>
        <select name="sel_subcategory" id="sel_subcategory" required>
          <option value="">-- Select Subcategory --</option>
          <?php
          if ($categoryId != "") {
            $subRes = $Con->query("SELECT * FROM tbl_subcategory WHERE category_id='$categoryId'");
            while ($s = $subRes->fetch_assoc()) {
              $sel = ($subcategoryId == $s['subcategory_id']) ? "selected" : "";
              echo "<option value='{$s['subcategory_id']}' $sel>{$s['subcategory_name']}</option>";
            }
          }
          ?>
        </select>
      </td>
    </tr>

    <tr>
      <td>Photo</td>
      <td>
        <!-- Only required for new product -->
        <input type="file" name="photo" <?php echo ($productId == "") ? "required" : ""; ?>>
        <?php if ($productPhoto != "") { ?>
            <br><br><img src="<?php echo $productPhoto; ?>" width="100" height="100">
        <?php } ?>
      </td>
    </tr>

    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" value="Save">
        <input type="reset" value="Clear">
      </td>
    </tr>
  </table>
</form>
</div>

<!-- -------------------------- -->
<h3>📋 Registered Products</h3>
<div class="card">
<table>
  <tr>
    <th>No.</th>
    <th>Photo</th>
    <th>Name</th>
    <th>Details</th>
    <th>Brand</th>
    <th>Category</th>
    <th>Subcategory</th>
    <th>Action</th>
  </tr>

  <?php
  $i = 1;
  $selQry = "SELECT * FROM tbl_product p 
             INNER JOIN tbl_brand b ON p.brand_id=b.brand_id
             INNER JOIN tbl_subcategory s ON s.subcategory_id=p.subcategory_id
             INNER JOIN tbl_category c ON c.category_id=s.category_id";
  $res = $Con->query($selQry);

  if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
      echo "<tr>
              <td align='center'>$i</td>
              <td align='center'>";
      if ($row['product_photo'] != '') {
        echo "<img src='../Assets/Files/Product/{$row['product_photo']}' width='70' height='70'>";
      } else {
        echo "<span style='color:gray'>No Image</span>";
      }
      echo "</td>
            <td>{$row['product_name']}</td>
            <td>{$row['product_details']}</td>
            <td>{$row['brand_name']}</td>
            <td>{$row['category_name']}</td>
            <td>{$row['subcategory_name']}</td>
            <td align='center'>
              <a href='Product.php?eid={$row['product_id']}'>✏️ Edit</a> |
              <a href='Product.php?did={$row['product_id']}' onclick=\"return confirm('Delete this product?')\">🗑️ Delete</a>
            </td>
          </tr>";
      $i++;
    }
  } else {
    echo "<tr><td colspan='8' align='center'>No Products Found</td></tr>";
  }
  ?>
</table>
</div>

<script src="../Assets/JQ/JQuery.js"></script>
<script>
function getSubcategory(cid) {
  $.ajax({
    url: "../Assets/AjaxPages/AjaxSubcategory.php?cid=" + cid,
    success: function(html) {
      $("#sel_subcategory").html(html);
    }
  });
}
</script>

<?php include("Foot.php"); ?>
