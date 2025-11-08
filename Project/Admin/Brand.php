<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");

$brandId = "";
$brandName = "";

// DELETE
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_brand WHERE brand_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Brand Deleted Successfully");
            window.location = "Brand.php";
        </script>
        <?php
        exit();
    }
}

// EDIT (FETCH DATA)
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_brand WHERE brand_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        $brandId = $data['brand_id'];
        $brandName = $data['brand_name'];
    }
}

// INSERT / UPDATE
if (isset($_POST['btn_submit'])) {
    $brandName = $_POST['txt_brand'];
    $hiddenId  = $_POST['txt_hidden'];

    // ✅ Insert new record (with photo upload)
    if ($hiddenId == "") {
        $photo     = $_FILES['photo']['name'];
        $tempPhoto = $_FILES['photo']['tmp_name'];

        if ($photo != "") {
            move_uploaded_file($tempPhoto, "../Assets/Files/Brand/" . $photo);
        } else {
            $photo = "";
        }

        $insQry = "INSERT INTO tbl_brand(brand_name, brand_photo) VALUES('$brandName', '$photo')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Brand Inserted Successfully");
                window.location = "Brand.php";
            </script>
            <?php
        }
    } 
    // ✅ Update name only (no photo update)
    else {
        $updQry = "UPDATE tbl_brand SET brand_name='$brandName' WHERE brand_id='$hiddenId'";
        if ($Con->query($updQry)) {
            ?>
            <script>
                alert("Brand Updated Successfully");
                window.location = "Brand.php";
            </script>
            <?php
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Brand Management</title>

<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }
    body {
        margin: 0;
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }
    h3 {
        color: #2d3436;
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
    }
    .card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 25px 30px;
        width: 100%;
        max-width: 700px;
        margin-bottom: 40px;
        transition: 0.3s;
    }
    .card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    td, th {
        padding: 10px 8px;
        text-align: left;
        font-size: 14px;
    }
    th {
        background-color: #2196f3;
        color: white;
        text-align: center;
    }
    tr:nth-child(even) {
        background-color: #f2f8ff;
    }
    tr:hover {
        background-color: #e3f2fd;
        transition: 0.2s;
    }
    input[type="text"], input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        transition: 0.3s;
        font-size: 14px;
    }
    input[type="text"]:focus {
        border-color: #2196f3;
        box-shadow: 0 0 5px rgba(33,150,243,0.3);
        outline: none;
    }
    input[type="submit"], input[type="reset"] {
        background: #2196f3;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        cursor: pointer;
        font-size: 15px;
        transition: 0.3s;
        margin: 5px;
    }
    input[type="reset"] {
        background: #636e72;
    }
    input[type="submit"]:hover {
        background: #42a5f5;
    }
    input[type="reset"]:hover {
        background: #b2bec3;
    }
    .a {
        text-decoration: none;
        color: #0984e3;
        font-weight: 500;
        transition: 0.3s;
    }
    .a:hover {
        color: #0652dd;
        text-decoration: underline;
    }
</style>
</head>

<body>

<h3>Brand Registration</h3>
<div class="card" style="margin-left:150px">
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="">
  <table>
    <tr>
      <td><label for="txt_brand">Brand Name</label></td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $brandId ?>" />
        <input type="text" name="txt_brand" id="txt_brand" placeholder="Enter brand name" value="<?php echo $brandName ?>" required />
      </td>
    </tr>
    <!-- ✅ Show photo field only for new brand -->
    <?php if ($brandId == "") { ?>
    <tr>
      <td><label for="photo">Photo</label></td>
      <td><input type="file" name="photo" id="photo" required /></td>
    </tr>
    <?php } ?>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Save" />
        <input type="reset" name="btn_reset" id="btn_reset" value="Clear" />
      </td>
    </tr>
  </table>
</form>
</div>

<h3>Registered Brands</h3>
<div class="card" style="margin-left:150px">
<table border="1" cellpadding="5">
  <tr>
    <th>Sl. No</th>
    <th>Brand Name</th>
    <th>Photo</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_brand";
  $res = $Con->query($selQry);
  while ($data = $res->fetch_assoc()) {
      $i++;
      ?>
      <tr>
        <td align="center"><?php echo $i ?></td>
        <td><?php echo $data['brand_name'] ?></td>
        <td align="center">
          <?php if($data['brand_photo'] != '') { ?>
            <img src="../Assets/Files/Brand/<?php echo $data['brand_photo']; ?>" width="80" height="80" style="border-radius:10px;">
          <?php } else { echo "No Image"; } ?>
        </td>
        <td align="center">
          <a href="Brand.php?eid=<?php echo $data['brand_id'] ?>" class="a">✏️ Edit</a> | 
          <a href="Brand.php?did=<?php echo $data['brand_id'] ?>" onclick="return confirm('Are you sure you want to delete this record?');" class="a">🗑️ Delete</a>
        </td>
      </tr>
      <?php
  }
  if ($i == 0) {
      echo "<tr><td colspan='4' align='center'>No brands found</td></tr>";
  }
  ?>
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
