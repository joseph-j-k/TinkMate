<?php include("Head.php"); ?>
<?php
session_start();
include("../Assets/Connection/connection.php");

if (!isset($_GET['pid'])) {
    echo "<script>alert('No product selected'); window.location='ModeratorProductList.php';</script>";
    exit();
}

$product_id = $_GET['pid'];
$moderator_id = $_SESSION['mid'];

if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $description = $_POST['txt_description'];
    $solution = $_POST['txt_solution'];

    // File upload (optional)
    $file = "";
    if ($_FILES['file_problem']['name'] != "") {
        $file = $_FILES['file_problem']['name'];
        $tempFile = $_FILES['file_problem']['tmp_name'];
        move_uploaded_file($tempFile, "../Assets/Files/Problems/" . $file);
    }

    $insQry = "INSERT INTO tbl_problem(problem_title, problem_description, problem_solution, problem_file, moderator_id, product_id) 
               VALUES('" . $title . "', '" . $description . "', '" . $solution . "', '" . $file . "', '" . $moderator_id . "', '" . $product_id . "')";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Problem added successfully!");
            window.location="AddProblem.php?pid=<?php echo $product_id; ?>";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Add Problem</title>

<!-- 🌈 Modern Blue-White Theme -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    h2 {
        text-align: center;
        color: #1565c0;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .container {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        max-width: 90%;
        width: 800px;
        margin: 0 auto 40px auto;
        padding: 30px 40px;
        transition: 0.3s;
    }

    .container:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    p {
        background: #e8f1fd;
        padding: 10px 15px;
        border-left: 5px solid #2196f3;
        border-radius: 8px;
        color: #2c3e50;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    td {
        padding: 10px 5px;
        vertical-align: middle;
        font-size: 15px;
        color: #333;
    }

    td:first-child {
        color: #1565c0;
        font-weight: 600;
        width: 35%;
    }

    input[type="text"], textarea, input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #bbb;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
    }

    input[type="text"]:focus, textarea:focus {
        border-color: #2196f3;
        box-shadow: 0 0 5px rgba(33,150,243,0.3);
        outline: none;
    }

    input[type="submit"] {
        background: #2196f3;
        color: #fff;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }

    input[type="submit"]:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    /* Problems List */
    table.list {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .list th {
        background: #1976d2;
        color: #fff;
        padding: 10px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .list td {
        text-align: center;
        padding: 10px;
        border-bottom: 1px solid #eee;
    }

    .list tr:nth-child(even) {
        background: #f4f8fb;
    }

    .list tr:hover {
        background: #e3f2fd;
    }

    a {
        text-decoration: none;
        color: #1976d2;
        font-weight: 500;
    }

    a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .container {
            width: 95%;
            padding: 20px;
        }

        td:first-child {
            width: 100%;
            text-align: left;
        }

        .list th, .list td {
            font-size: 13px;
            padding: 8px;
        }
    }
</style>
</head>

<body>

<h2>🛠️ Add Problem for Product</h2>

<div class="container">
<?php
// Show product details
$selP = "SELECT *
         FROM tbl_product p
         INNER JOIN tbl_brand b ON p.brand_id=b.brand_id
         INNER JOIN tbl_subcategory s ON p.subcategory_id=s.subcategory_id
         INNER JOIN tbl_category c ON s.category_id=c.category_id
         WHERE p.product_id='" . $product_id . "'";
$resP = $Con->query($selP);
$product = $resP->fetch_assoc();
?>
<p>
<b>Product:</b> <?php echo $product['product_name']; ?> | 
<b>Brand:</b> <?php echo $product['brand_name']; ?> | 
<b>Category:</b> <?php echo $product['category_name']; ?> | 
<b>Subcategory:</b> <?php echo $product['subcategory_name']; ?>
</p>

<form method="post" enctype="multipart/form-data">
  <table>
    <tr>
      <td>Problem Title</td>
      <td><input type="text" name="txt_title" required /></td>
    </tr>
    <tr>
      <td>Description</td>
      <td><textarea name="txt_description" rows="4" required></textarea></td>
    </tr>
    <tr>
      <td>Solution</td>
      <td><textarea name="txt_solution" rows="4" required></textarea></td>
    </tr>
    <tr>
      <td>File (optional)</td>
      <td><input type="file" name="file_problem" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" value="Add Problem" />
      </td>
    </tr>
  </table>
</form>
</div>

<h2>📋 Problems Added for this Product</h2>
<div class="container">
<table class="list">
  <tr>
    <th>SL No</th>
    <th>Title</th>
    <th>Description</th>
    <th>Solution</th>
    <th>File</th>
  </tr>
  <?php
  $i = 0;
  $sel = "SELECT * FROM tbl_problem WHERE moderator_id='" . $moderator_id . "' AND product_id='" . $product_id . "'";
  $res = $Con->query($sel);
  while ($row = $res->fetch_assoc()) {
      $i++;
      echo "<tr>
              <td>{$i}</td>
              <td>{$row['problem_title']}</td>
              <td>{$row['problem_description']}</td>
              <td>{$row['problem_solution']}</td>
              <td>";
      if ($row['problem_file'] != "") {
          echo "<a href='../Assets/Files/Problems/{$row['problem_file']}' target='_blank'>View File</a>";
      } else {
          echo "No File";
      }
      echo "</td></tr>";
  }
  if ($i == 0) {
      echo "<tr><td colspan='5' style='text-align:center; color:#777;'>No problems added yet.</td></tr>";
  }
  ?>
</table>
</div>
</body>
</html>
<?php include("Foot.php"); ?>