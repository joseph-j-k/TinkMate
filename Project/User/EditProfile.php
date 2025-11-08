<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/connection.php");
session_start();

// Fetch user details
$sel = "SELECT * FROM tbl_user u 
        INNER JOIN tbl_place p ON u.place_id=p.place_id 
        INNER JOIN tbl_district d ON p.district_id=d.district_id 
        WHERE u.user_id='" . $_SESSION['uid'] . "'";
$row = $Con->query($sel);
$data = $row->fetch_assoc();

if (isset($_POST['btn_update'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];
    $place = $_POST['sel_place'];

    // Photo Upload
    $photo = $_FILES['file_photo']['name'];
    $tempPhoto = $_FILES['file_photo']['tmp_name'];

    if ($photo != "") {
        $path = "../Assets/Files/UserPhotos/" . $photo;
        move_uploaded_file($tempPhoto, $path);
    } else {
        $photo = $data['user_photo']; // keep old photo
    }

    $upQry = "UPDATE tbl_user 
              SET user_name='" . $name . "', 
                  user_email='" . $email . "', 
                  user_contact='" . $contact . "', 
                  user_address='" . $address . "', 
                  user_photo='" . $photo . "', 
                  place_id='" . $place . "' 
              WHERE user_id='" . $_SESSION['uid'] . "'";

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
            alert("Error updating profile");
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Edit Profile</title>

<!-- 🌈 Modern UI Styling -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        margin: 0;
        background: linear-gradient(135deg, #e3f2fd, #ffffff);

    }

    .form-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 30px 35px;
        max-width: 600px;
        width: 100%;
        transition: 0.3s;
    }

    .form-card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 25px;
        font-weight: 600;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 10px 5px;
        font-size: 15px;
        color: #333;
    }

    input[type="text"],
    input[type="email"],
    textarea,
    select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    textarea:focus,
    select:focus {
        border-color: #2196f3;
        box-shadow: 0 0 5px rgba(33,150,243,0.3);
        outline: none;
    }

    input[type="file"] {
        margin-top: 5px;
        font-size: 14px;
    }

    .preview {
        margin-top: 10px;
        text-align: center;
    }

    .preview img {
        width: 120px;
        height: 120px;
        border-radius: 10px;
        object-fit: cover;
        border: 3px solid #2196f3;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    input[type="submit"] {
        background: #2196f3;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 15px;
        cursor: pointer;
        transition: 0.3s;
        display: block;
        margin: 15px auto 0;
    }

    input[type="submit"]:hover {
        background: #42a5f5;
    }

    @media (max-width: 480px) {
        .form-card {
            padding: 25px;
        }

        td {
            font-size: 13px;
        }

        input, select, textarea {
            font-size: 13px;
        }
    }
</style>
</head>

<body>

<div class="form-card" style="margin-left:350px; margin-top:100px">
<h2>✏️ Edit Profile</h2>
<form method="post" enctype="multipart/form-data">
  <table>
    <tr>
      <td>Name</td>
      <td><input type="text" name="txt_name" value="<?php echo $data['user_name']; ?>" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input type="email" name="txt_email" value="<?php echo $data['user_email']; ?>" required /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact" value="<?php echo $data['user_contact']; ?>" required /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea name="txt_address" rows="4" required><?php echo $data['user_address']; ?></textarea></td>
    </tr>
    <tr>
      <td>District</td>
      <td>
        <select name="sel_district" id="sel_district" onchange="getPlace(this.value)">
          <option value="">--Select District--</option>
          <?php
          $disQry = "SELECT * FROM tbl_district";
          $resDis = $Con->query($disQry);
          while ($dis = $resDis->fetch_assoc()) {
              $selected = ($dis['district_id'] == $data['district_id']) ? "selected" : "";
              echo "<option value='{$dis['district_id']}' $selected>{$dis['district_name']}</option>";
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Place</td>
      <td>
        <select name="sel_place" id="sel_place" required>
          <option value="">--Select Place--</option>
          <?php
          $placeQry = "SELECT * FROM tbl_place WHERE district_id='" . $data['district_id'] . "'";
          $resPlace = $Con->query($placeQry);
          while ($pl = $resPlace->fetch_assoc()) {
              $selected = ($pl['place_id'] == $data['place_id']) ? "selected" : "";
              echo "<option value='{$pl['place_id']}' $selected>{$pl['place_name']}</option>";
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Photo</td>
      <td>
        <input type="file" name="file_photo" id="file_photo" accept="image/*" onchange="previewImage(event)" />
        <div class="preview">
          <img id="photoPreview" src="../Assets/Files/UserPhotos/<?php echo $data['user_photo']; ?>" alt="Profile Photo" />
        </div>
      </td>
    </tr>
  </table>
  <input type="submit" name="btn_update" value="💾 Update Profile" />
</form>
</div>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getPlace(did) {
  $.ajax({
    url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
    success: function (result) {
      $("#sel_place").html(result);
    }
  });
}

// 🌟 Live Image Preview
function previewImage(event) {
  const reader = new FileReader();
  reader.onload = function() {
    document.getElementById('photoPreview').src = reader.result;
  };
  reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>
<?php include("Foot.php"); ?>