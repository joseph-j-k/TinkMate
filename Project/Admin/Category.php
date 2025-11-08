<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");

$categoryId = "";
$categoryName = "";

// DELETE
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_category WHERE category_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Category Deleted Successfully");
            window.location = "Category.php";
        </script>
        <?php
        exit();
    }
}

// EDIT (FETCH DATA)
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_category WHERE category_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        $categoryId = $data['category_id'];
        $categoryName = $data['category_name'];
    }
}

// INSERT / UPDATE
if (isset($_POST['btn_submit'])) {
    $categoryName = $_POST['txt_category'];
    $hiddenId = $_POST['txt_hidden'];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_category SET category_name='" . $categoryName . "' WHERE category_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
            ?>
            <script>
                alert("Category Updated Successfully");
                window.location = "Category.php";
            </script>
            <?php
        }
    } else {
        $insQry = "INSERT INTO tbl_category(category_name) VALUES('" . $categoryName . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Category Inserted Successfully");
                window.location = "Category.php";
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
<title>Category Management</title>

<!-- 🌈 Modern Admin Theme -->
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

    input[type="text"] {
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

    @media (max-width: 600px) {
        .card {
            padding: 20px;
            width: 90%;
        }

        td, th {
            font-size: 13px;
        }

        input[type="text"], input[type="submit"], input[type="reset"] {
            font-size: 13px;
        }
    }
</style>
</head>

<body>

<h3>Category Registration</h3>
<div class="card" style="margin-left:150px">
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td><label for="txt_category">Category Name</label></td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $categoryId ?>" />
        <input type="text" name="txt_category" id="txt_category" placeholder="Enter category name" value="<?php echo $categoryName ?>" required />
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

<h3>Registered Categories</h3>
<div class="card" style="margin-left:150px">
<table border="1" cellpadding="5">
  <tr>
    <th>Sl. No</th>
    <th>Category</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_category";
  $res = $Con->query($selQry);
  while ($data = $res->fetch_assoc()) {
      $i++;
  ?>
  <tr>
    <td align="center"><?php echo $i ?></td>
    <td><?php echo $data['category_name'] ?></td>
    <td align="center">
      <a href="Category.php?eid=<?php echo $data['category_id'] ?>" class="a">✏️ Edit</a> |
      <a href="Category.php?did=<?php echo $data['category_id'] ?>" onclick="return confirm('Are you sure you want to delete this record?');" class="a">🗑️ Delete</a>
    </td>
  </tr>
  <?php
  }
  if ($i == 0) {
      echo "<tr><td colspan='3' align='center'>No records found</td></tr>";
  }
  ?>
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
