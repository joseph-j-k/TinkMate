<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_save'])) {
    $name     = $_POST['txt_name'];
    $email    = $_POST['txt_email'];
    $contact  = $_POST['txt_contact'];
    $address  = $_POST['txt_address'];
    $district = $_POST['sel_district'];
    $place    = $_POST['sel_place'];
    $password = $_POST['txt_password'];
    $repass   = $_POST['txt_repassword'];

    $photo     = $_FILES['file_photo']['name'];
    $tempPhoto = $_FILES['file_photo']['tmp_name'];
    move_uploaded_file($tempPhoto, "../Assets/Files/UserPhotos/" . $photo);

    if ($password != $repass) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {
        $insqry = "INSERT INTO tbl_user(user_name, user_email, user_contact, user_address, user_password, user_photo, place_id) 
                   VALUES ('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $password . "','" . $photo . "','" . $place . "')";
        if ($Con->query($insqry)) {
            ?>
            <script>
                alert("Registration Successful. Please login.");
                window.location = "Login.php";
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
<title>User Registration</title>

<style>
    * { box-sizing: border-box; font-family: "Poppins", sans-serif; }

    body {
        background: linear-gradient(135deg, #74b9ff, #a29bfe);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px;
        margin: 0;
    }

    .register-container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 550px;
        transition: 0.3s;
    }

    .register-container:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
        color: #2d3436;
        margin-bottom: 25px;
    }

    table { width: 100%; border-collapse: collapse; }

    td { padding: 10px 0; color: #333; vertical-align: top; }

    input[type="text"], input[type="email"], input[type="password"], input[type="file"], select, textarea {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 14px;
        transition: 0.3s;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #0984e3;
        box-shadow: 0 0 5px rgba(9,132,227,0.3);
        outline: none;
    }

    textarea { resize: none; }

    .btn-group { text-align: center; margin-top: 20px; }

    input[type="submit"], input[type="reset"] {
        background: #0984e3;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 25px;
        cursor: pointer;
        font-size: 15px;
        margin: 5px;
        transition: 0.3s;
    }

    input[type="reset"] { background: #636e72; }

    input[type="submit"]:hover { background: #74b9ff; }
    input[type="reset"]:hover { background: #b2bec3; }

    small { display: block; color: #888; font-size: 12px; }

    @media (max-width: 600px) {
        .register-container { padding: 20px; }
        td { display: block; width: 100%; }
        td:first-child { font-weight: 600; margin-top: 10px; }
    }
</style>
</head>

<body>
<div class="register-container">
    <h2>User Registration</h2>
    <form enctype="multipart/form-data" method="post" action="" onsubmit="return validateForm()">
      <table>
        <tr>
          <td>Name</td>
          <td>
            <input type="text" name="txt_name" id="txt_name"
                   pattern="[A-Za-z ]{3,50}"
                   title="Only alphabets allowed, min 3 characters"
                   required />
          </td>
        </tr>
        <tr>
          <td>Email</td>
          <td><input type="email" required name="txt_email" id="txt_email" /></td>
        </tr>
        <tr>
          <td>Contact</td>
          <td>
            <input type="text" required name="txt_contact" id="txt_contact"
                   pattern="[6-9]{1}[0-9]{9}" maxlength="10"
                   title="Enter a valid 10-digit mobile number" />
          </td>
        </tr>
        <tr>
          <td>Address</td>
          <td><textarea name="txt_address" id="txt_address" cols="40" rows="4" required></textarea></td>
        </tr>
        <tr>
          <td>District</td>
          <td>
            <select name="sel_district" id="sel_district" onchange="getPlace(this.value)" required>
              <option value="">--Select District--</option>
              <?php
              $selq = "SELECT * FROM tbl_district";
              $row = $Con->query($selq);
              while ($data = $row->fetch_assoc()) {
              ?>
              <option value="<?php echo $data['district_id']; ?>">
                <?php echo $data['district_name']; ?>
              </option>
              <?php } ?>
            </select>
          </td>
        </tr>
        <tr>
          <td>Place</td>
          <td>
            <select name="sel_place" id="sel_place" required>
              <option value="">--Select Place--</option>
            </select>
          </td>
        </tr>
        <tr>
          <td>Photo</td>
          <td><input type="file" name="file_photo" id="file_photo" accept="image/*" required />
              <small>Max file size: 2MB</small></td>
        </tr>
        <tr>
          <td>Password</td>
          <td>
            <input type="password" name="txt_password" id="txt_password"
                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                   title="At least one number, uppercase, lowercase, min 8 chars"
                   required />
          </td>
        </tr>
        <tr>
          <td>Re-Enter Password</td>
          <td><input type="password" name="txt_repassword" id="txt_repassword" required /></td>
        </tr>
      </table>
      <div class="btn-group">
        <input type="submit" name="btn_save" id="btn_save" value="Register" />
        <input type="reset" value="Cancel" />
      </div>
    </form>
</div>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getPlace(did) {
    $.ajax({
        url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
        success: function(result) {
            $("#sel_place").html(result);
        }
    });
}

// ✅ Client-side validation
function validateForm() {
    let pass = document.getElementById("txt_password").value;
    let repass = document.getElementById("txt_repassword").value;
    let email = document.getElementById("txt_email").value.trim();
    let photo = document.getElementById("file_photo").files[0];

    // Email validation
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    // Password match
    if (pass !== repass) {
        alert("Passwords do not match!");
        return false;
    }

    // Password strength check
    const passPattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/;
    if (!passPattern.test(pass)) {
        alert("Password must include uppercase, lowercase, number, and be 8+ characters long.");
        return false;
    }

    // File size validation
    if (photo && photo.size > 2 * 1024 * 1024) {
        alert("Photo size should not exceed 2MB.");
        return false;
    }

    return true;
}
</script>
</body>
</html>
