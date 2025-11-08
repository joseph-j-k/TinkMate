<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");

$districtId = "";
$districtName = "";

// INSERT / UPDATE
if (isset($_POST['btn_submit'])) {
    $districtName = $_POST['txt_district'];
    $districtId = $_POST['txt_id'];

    if ($districtId == "") {
        $insQry = "INSERT INTO tbl_district(district_name) VALUES('" . $districtName . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("District Inserted Successfully");
                window.location = "District.php";
            </script>
            <?php
        }
    } else {
        $updQry = "UPDATE tbl_district SET district_name='" . $districtName . "' WHERE district_id='" . $districtId . "'";
        if ($Con->query($updQry)) {
            ?>
            <script>
                alert("District Updated Successfully");
                window.location = "District.php";
            </script>
            <?php
        }
    }
}

// DELETE
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("District Deleted Successfully");
            window.location = "District.php";
        </script>
        <?php
        exit();
    }
}

// EDIT (FETCH DATA)
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_district WHERE district_id='" . $_GET['eid'] . "'";
    $res = $Con->query($selQry);
    if ($data = $res->fetch_assoc()) {
        $districtId = $data['district_id'];
        $districtName = $data['district_name'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>District Management</title>

<!-- 💅 Modern CSS Design -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #dfe9f3, #ffffff);
    }

    h3 {
        color: #2d3436;
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
    }

    /* Card style form */
    .form-card, .table-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        padding: 25px 30px;
        width: 100%;
        max-width: 600px;
        margin-bottom: 40px;
        transition: 0.3s;
    }

    .form-card:hover, .table-card:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td, th {
        padding: 10px 8px;
        text-align: left;
    }

    th {
        background-color: #2196f3;
        color: white;
        font-weight: 600;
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
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
        font-size: 15px;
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
        .form-card, .table-card {
            width: 90%;
            padding: 20px;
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

<h3>District Registration</h3>
<div class="form-card" style="margin-left:150px">
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td><label for="txt_district">District Name</label></td>
      <td>
        <input type="hidden" name="txt_id" value="<?php echo $districtId; ?>" />
        <input type="text" name="txt_district" id="txt_district" placeholder="Enter district name" value="<?php echo $districtName; ?>" required />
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

<h3>Registered Districts</h3>
<div class="table-card" style="margin-left:150px">
<table border="1" cellpadding="5">
  <tr>
    <th>Sl. No</th>
    <th>District</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_district";
  $res = $Con->query($selQry);
  while ($data = $res->fetch_assoc()) {
      $i++;
  ?>
  <tr>
    <td align="center"><?php echo $i; ?></td>
    <td><?php echo $data['district_name']; ?></td>
    <td align="center">
      <a href="District.php?eid=<?php echo $data['district_id']; ?>" class="a">✏️ Edit</a> |
      <a href="District.php?did=<?php echo $data['district_id']; ?>" onclick="return confirm('Are you sure you want to delete this record?');" class="a">🗑️ Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>
</div>

</body>
</html>

<?php include("Foot.php"); ?>
