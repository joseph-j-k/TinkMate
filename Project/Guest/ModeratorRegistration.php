<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $qualification = $_POST['txt_qualif'];
    $password = $_POST['txt_pass'];
    $brand = $_POST['sel_brand'];

    // Photo Upload
    $photo = $_FILES['file_photo']['name'];
    $tempPhoto = $_FILES['file_photo']['tmp_name'];
    move_uploaded_file($tempPhoto, "../Assets/Files/Moderator/Photo/" . $photo);

    // Proof Upload
    $proof = $_FILES['file_proof']['name'];
    $tempProof = $_FILES['file_proof']['tmp_name'];
    move_uploaded_file($tempProof, "../Assets/Files/Moderator/Proof/" . $proof);

    // Insert Query
    $insq = "INSERT INTO tbl_moderator(moderator_name, moderator_email, moderator_photo, moderator_proof, moderator_qualification, moderator_password, brand_id) 
             VALUES ('" . $name . "','" . $email . "','" . $photo . "','" . $proof . "','" . $qualification . "','" . $password . "','" . $brand . "')";

    if ($Con->query($insq)) {
        ?>
        <script>
            alert("Moderator Registration Successful. Please wait for verification.");
            window.location = "ModeratorRegistration.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Moderator Registration</title>

<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e8f9f1, #ffffff);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        margin: 0;
    }

    .container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        width: 100%;
        max-width: 550px;
        transition: 0.3s;
    }

    .container:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 10px 0;
        color: #333;
        vertical-align: top;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="file"],
    select {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: 0.3s;
        font-size: 14px;
    }

    input:focus, select:focus {
        border-color: #2575fc;
        outline: none;
        box-shadow: 0 0 5px rgba(37,117,252,0.4);
    }

    .btn-group {
        text-align: center;
        margin-top: 20px;
    }

    input[type="submit"], input[type="reset"] {
        background: #2575fc;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 25px;
        cursor: pointer;
        font-size: 15px;
        margin: 5px;
        transition: 0.3s;
    }

    input[type="reset"] {
        background: #636e72;
    }

    input[type="submit"]:hover {
        background: #74b9ff;
    }

    input[type="reset"]:hover {
        background: #b2bec3;
    }

    small {
        display: block;
        color: #888;
        margin-top: 3px;
        font-size: 12px;
    }

    .error {
        color: #d32f2f;
        font-size: 13px;
        margin-top: 5px;
    }

    @media (max-width: 600px) {
        .container {
            padding: 20px;
        }

        td {
            display: block;
            width: 100%;
        }

        td:first-child {
            font-weight: 600;
            margin-top: 10px;
        }
    }
</style>
</head>

<body>
<div class="container">
    <h2>Moderator Registration</h2>
    <form id="moderatorForm" action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
      <table>
        <tr>
          <td>Name</td>
          <td>
            <input type="text" name="txt_name" id="txt_name" pattern="[A-Za-z ]{3,50}" 
                   title="Only alphabets allowed, minimum 3 characters" required />
          </td>
        </tr>
        <tr>
          <td>Email</td>
          <td>
            <input type="email" name="txt_email" id="txt_email" required />
          </td>
        </tr>
        <tr>
          <td>Brand</td>
          <td>
            <select name="sel_brand" id="sel_brand" required>
              <option value="">---Select---</option>
              <?php 
              $sel = "SELECT * FROM tbl_brand";
              $res = $Con->query($sel);
              while ($data = $res->fetch_assoc()) {       
              ?>
              <option value="<?php echo $data['brand_id']; ?>">
                <?php echo $data['brand_name']; ?>
              </option>
              <?php } ?>
            </select>
          </td>
        </tr>
        <tr>
          <td>Photo</td>
          <td><input type="file" name="file_photo" id="file_photo" accept="image/*" required />
              <small>Max file size: 2MB</small></td>
        </tr>
        <tr>
          <td>Proof</td>
          <td><input type="file" name="file_proof" id="file_proof" accept="image/*,application/pdf" required />
              <small>Accepted: image or PDF, Max 2MB</small></td>
        </tr>
        <tr>
          <td>Qualification</td>
          <td><input type="text" name="txt_qualif" id="txt_qualif" required /></td>
        </tr>
        <tr>
          <td>Password</td>
          <td>
            <input type="password" name="txt_pass" id="txt_pass"
                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                   title="Must contain at least one number, one uppercase, one lowercase letter, and at least 8 characters"
                   required />
            <small id="passHint">Must contain: uppercase, lowercase, number, min 8 chars.</small>
          </td>
        </tr>
      </table>
      <div class="btn-group">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="reset" value="Cancel" />
      </div>
    </form>
</div>

<script>
function validateForm() {
    const email = document.getElementById("txt_email").value.trim();
    const pass = document.getElementById("txt_pass").value.trim();
    const photo = document.getElementById("file_photo").files[0];
    const proof = document.getElementById("file_proof").files[0];

    // Validate email format
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    // Validate password
    const passPattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/;
    if (!passPattern.test(pass)) {
        alert("Password must contain uppercase, lowercase, number, and be at least 8 characters long.");
        return false;
    }

    // Validate photo size (<2MB)
    if (photo && photo.size > 2 * 1024 * 1024) {
        alert("Photo size should not exceed 2MB.");
        return false;
    }

    // Validate proof size and type
    if (proof) {
        const allowedTypes = ["image/png", "image/jpeg", "application/pdf"];
        if (!allowedTypes.includes(proof.type)) {
            alert("Proof must be an image or PDF file.");
            return false;
        }
        if (proof.size > 2 * 1024 * 1024) {
            alert("Proof file size should not exceed 2MB.");
            return false;
        }
    }

    return true;
}
</script>

</body>
</html>
