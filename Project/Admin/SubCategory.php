<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");

$subcategoryId = "";
$subcategoryName = "";
$categoryId = "";

// INSERT / UPDATE
if (isset($_POST['btn_submit'])) {
    $subcategoryName = $_POST['txt_subcategory'];
    $categoryId = $_POST['sel_category'];
    $hiddenId = $_POST['txt_hidden'];

    if ($hiddenId == "") {
        $insQry = "INSERT INTO tbl_subcategory(subcategory_name, category_id) VALUES('" . $subcategoryName . "','" . $categoryId . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Subcategory Inserted Successfully");
                window.location = "Subcategory.php";
            </script>
            <?php
        }
    } else {
        $updQry = "UPDATE tbl_subcategory SET subcategory_name='" . $subcategoryName . "', category_id='" . $categoryId . "' WHERE subcategory_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
            ?>
            <script>
                alert("Subcategory Updated Successfully");
                window.location = "Subcategory.php";
            </script>
            <?php
        }
    }
}

// DELETE
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_subcategory WHERE subcategory_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Subcategory Deleted Successfully");
            window.location = "Subcategory.php";
        </script>
        <?php
        exit();
    }
}

// EDIT (FETCH DATA)
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_subcategory WHERE subcategory_id='" . $_GET['eid'] . "'";
    $res = $Con->query($selQry);
    if ($data = $res->fetch_assoc()) {
        $subcategoryId = $data['subcategory_id'];
        $subcategoryName = $data['subcategory_name'];
        $categoryId = $data['category_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Subcategory Management</title>

<!-- 🌈 Modern Responsive CSS -->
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
        max-width: 750px;
        margin-bottom: 40px;
        transition: 0.3s;
    }

    .card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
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

    input[type="text"],
    select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        transition: 0.3s;
        font-size: 14px;
    }

    input[type="text"]:focus,
    select:focus {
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

    @media (max-width: 600px) {
        .card {
            padding: 20px;
            width: 90%;
        }

        td, th {
            font-size: 13px;
        }

        input[type="text"], select, input[type="submit"], input[type="reset"] {
            font-size: 13px;
        }
    }
</style>
</head>

<body>

<h3>Subcategory Registration</h3>
<div class="card" style="margin-left:150px">
<form method="post" action="">
  <table>
    <tr>
      <td><label for="sel_category">Category</label></td>
      <td>
        <select name="sel_category" id="sel_category" required>
          <option value="">--Select Category--</option>
          <?php
          $catQry = "SELECT * FROM tbl_category";
          $catRes = $Con->query($catQry);
          while ($cat = $catRes->fetch_assoc()) {
              $selected = ($categoryId == $cat['category_id']) ? "selected" : "";
              echo "<option value='{$cat['category_id']}' $selected>{$cat['category_name']}</option>";
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td><label for="txt_subcategory">Subcategory</label></td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $subcategoryId; ?>" />
        <input type="text" name="txt_subcategory" id="txt_subcategory" placeholder="Enter subcategory name" value="<?php echo $subcategoryName; ?>" required />
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Save" />
        <input type="reset" name="btn_reset" id="btn_reset" value="Clear" />
      </td>
    </tr>
  </table>
</form>
</div>

<h3>Registered Subcategories</h3>
<div class="card" style="margin-left:150px">
<table border="1" cellpadding="5">
  <tr>
    <th>Sl. No</th>
    <th>Category</th>
    <th>Subcategory</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_subcategory s INNER JOIN tbl_category c ON s.category_id = c.category_id";
  $res = $Con->query($selQry);
  while ($data = $res->fetch_assoc()) {
      $i++;
      ?>
      <tr>
        <td align="center"><?php echo $i; ?></td>
        <td><?php echo $data['category_name']; ?></td>
        <td><?php echo $data['subcategory_name']; ?></td>
        <td align="center">
          <a href="Subcategory.php?eid=<?php echo $data['subcategory_id']; ?>">✏️ Edit</a> |
          <a href="Subcategory.php?did=<?php echo $data['subcategory_id']; ?>" onclick="return confirm('Are you sure you want to delete this subcategory?');">🗑️ Delete</a>
        </td>
      </tr>
      <?php
  }
  ?>
</table>
</div>

</body>
</html>

<?php include("Foot.php"); ?>
