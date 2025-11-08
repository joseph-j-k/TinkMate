<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/connection.php");
session_start();

// Fetch moderator data
$sel = "SELECT * FROM tbl_moderator WHERE moderator_id='" . $_SESSION['mid'] . "'";
$row = $Con->query($sel);
$data = $row->fetch_assoc();

if (isset($_POST['btn_update'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $qualification = $_POST['txt_qualification'];
    $brand = $_POST['sel_brand'];

    // Handle photo upload
    $photo = $_FILES['file_photo']['name'];
    $tempPhoto = $_FILES['file_photo']['tmp_name'];

    if ($photo != "") {
        $path = "../Assets/Files/Moderator/Photo/" . $photo;
        move_uploaded_file($tempPhoto, $path);
    } else {
        $photo = $data['moderator_photo']; // keep old photo if not uploaded
    }

    $upQry = "UPDATE tbl_moderator 
              SET moderator_name='" . $name . "', 
                  moderator_email='" . $email . "', 
                  moderator_qualification='" . $qualification . "', 
                  moderator_photo='" . $photo . "', 
                  brand_id='" . $brand . "'
              WHERE moderator_id='" . $_SESSION['mid'] . "'";

    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Profile Updated Successfully");
            window.location = "MyProfile.php";
        </script>
        <?php
    } else {
        ?>
        <script>
            alert("Error while updating profile");
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Edit Moderator Profile</title>

<!-- 🌈 Modern Blue-White Theme -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    .edit-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 500px;
        padding: 35px;
        transition: 0.3s;
    }

    .edit-card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    h2 {
        color: #1565c0;
        font-size: 24px;
        margin-bottom: 25px;
        text-align: center;
        font-weight: 600;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 10px 5px;
        color: #333;
        font-size: 15px;
        vertical-align: middle;
    }

    td:first-child {
        font-weight: 600;
        color: #1976d2;
        width: 35%;
        text-align: right;
        padding-right: 10px;
    }

    input[type="text"],
    input[type="email"],
    select {
        width: 100%;
        padding: 10px;
        border: 1px solid #bbb;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    select:focus {
        border-color: #2196f3;
        box-shadow: 0 0 5px rgba(33,150,243,0.3);
        outline: none;
    }

    input[type="file"] {
        padding: 8px;
        font-size: 14px;
        border-radius: 8px;
    }

    img {
        margin-top: 10px;
        border-radius: 8px;
        border: 2px solid #90caf9;
        transition: 0.3s;
    }

    img:hover {
        transform: scale(1.05);
    }

    input[type="submit"],
    input[type="reset"] {
        background: #2196f3;
        color: #fff;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        margin: 10px 5px;
        transition: 0.3s;
    }

    input[type="submit"]:hover,
    input[type="reset"]:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    input[type="reset"] {
        background: #636e72;
    }

    @media (max-width: 480px) {
        .edit-card {
            width: 90%;
            padding: 25px;
        }

        h2 {
            font-size: 20px;
        }

        td {
            font-size: 13px;
        }

        td:first-child {
            width: 30%;
            text-align: left;
        }
    }
</style>
</head>

<body>
<div class="edit-card" style="margin-left: 390px; margin-top: 50px">
    <h2>✏️ Edit Profile</h2>
    <form method="post" enctype="multipart/form-data">
      <table>
        <tr>
          <td>Name</td>
          <td><input type="text" name="txt_name" value="<?php echo $data['moderator_name']; ?>" required /></td>
        </tr>
        <tr>
          <td>Email</td>
          <td><input type="email" name="txt_email" value="<?php echo $data['moderator_email']; ?>" required /></td>
        </tr>
        <tr>
          <td>Qualification</td>
          <td><input type="text" name="txt_qualification" value="<?php echo $data['moderator_qualification']; ?>" required /></td>
        </tr>
        <tr>
          <td>Brand</td>
          <td>
            <select name="sel_brand" required>
              <option value="">--Select--</option>
              <?php
              $selBrand = "SELECT * FROM tbl_brand";
              $resBrand = $Con->query($selBrand);
              while ($brand = $resBrand->fetch_assoc()) {
                  $selected = ($brand['brand_id'] == $data['brand_id']) ? "selected" : "";
                  echo "<option value='{$brand['brand_id']}' $selected>{$brand['brand_name']}</option>";
              }
              ?>
            </select>
          </td>
        </tr>
        <tr>
          <td>Photo</td>
          <td>
            <input type="file" name="file_photo" />
            <br>
            <img src="../Assets/Files/Moderator/Photo/<?php echo $data['moderator_photo']; ?>" width="100" height="100" alt="Moderator Photo" />
          </td>
        </tr>
        <tr>
          <td colspan="2" align="center">
            <input type="submit" name="btn_update" value="Update Profile" />
            <input type="reset" value="Cancel" />
          </td>
        </tr>
      </table>
    </form>
</div>
</body>
</html>
<?php include("Foot.php"); ?>