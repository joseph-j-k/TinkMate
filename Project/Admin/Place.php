<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");

$placeId = "";
$placeName = "";
$districtId = "";

// INSERT / UPDATE
if (isset($_POST['btn_submit'])) {
    $placeName = trim($_POST['txt_place']);
    $districtId = $_POST['sel_district'];
    $placeId = $_POST['txt_id'];

    if ($placeId == "") {
        $insQry = "INSERT INTO tbl_place(place_name, district_id) VALUES('" . $placeName . "','" . $districtId . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Place Inserted Successfully");
                window.location = "Place.php";
            </script>
            <?php
        }
    } else {
        $updQry = "UPDATE tbl_place SET place_name='" . $placeName . "', district_id='" . $districtId . "' WHERE place_id='" . $placeId . "'";
        if ($Con->query($updQry)) {
            ?>
            <script>
                alert("Place Updated Successfully");
                window.location = "Place.php";
            </script>
            <?php
        }
    }
}

// DELETE
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Place Deleted Successfully");
            window.location = "Place.php";
        </script>
        <?php
        exit();
    }
}

// EDIT (FETCH DATA)
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_place WHERE place_id='" . $_GET['eid'] . "'";
    $res = $Con->query($selQry);
    if ($data = $res->fetch_assoc()) {
        $placeId = $data['place_id'];
        $placeName = $data['place_name'];
        $districtId = $data['district_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Place Management</title>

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

    select, input[type="text"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        transition: 0.3s;
        font-size: 14px;
    }

    select:focus, input[type="text"]:focus {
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

<h3>Place Registration</h3>
<div class="card" style="margin-left:150px">
<form method="post" action="">
  <table>
    <tr>
      <td><label for="sel_district">District</label></td>
      <td>
        <select name="sel_district" id="sel_district" required>
          <option value="">--Select District--</option>
          <?php
          $sel = "SELECT * FROM tbl_district";
          $resl = $Con->query($sel);
          while ($data = $resl->fetch_assoc()) {
              $selected = ($districtId == $data["district_id"]) ? "selected" : "";
              echo "<option value='{$data['district_id']}' $selected>{$data['district_name']}</option>";
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td><label for="txt_place">Place Name</label></td>
      <td>
        <input type="hidden" name="txt_id" value="<?php echo $placeId; ?>" />
        <input type="text" name="txt_place" id="txt_place" placeholder="Enter place name" value="<?php echo $placeName; ?>" required />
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

<h3>Registered Places</h3>
<div class="card" style="margin-left:150px">
<table border="1" cellpadding="5">
  <tr>
    <th>Sl. No</th>
    <th>District</th>
    <th>Place</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id = d.district_id";
  $row = $Con->query($selQry);
  while ($data = $row->fetch_assoc()) {
      $i++;
      ?>
      <tr>
        <td align="center"><?php echo $i; ?></td>
        <td><?php echo $data['district_name']; ?></td>
        <td><?php echo $data['place_name']; ?></td>
        <td align="center">
          <a href="Place.php?eid=<?php echo $data['place_id']; ?>" class="a">✏️ Edit</a> |
          <a href="Place.php?did=<?php echo $data['place_id']; ?>" onclick="return confirm('Are you sure you want to delete this place?');" class="a">🗑️ Delete</a>
        </td>
      </tr>
      <?php
  }
  if ($i == 0) {
      echo "<tr><td colspan='4' align='center'>No records found</td></tr>";
  }
  ?>
</table>
</div>

</body>
</html>

<?php include("Foot.php"); ?>
