<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $currentpass = $_POST['txt_pass'];
    $newpass = $_POST['txt_newpass'];
    $retype = $_POST['txt_retypepass'];

    // Fetch current user password
    $selqry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
    $row = $Con->query($selqry);
    $data = $row->fetch_assoc();
    $oldpass = $data['user_password'];

    if ($currentpass == $oldpass) {
        if ($newpass == $retype) {
            $upqry = "UPDATE tbl_user 
                      SET user_password='" . $newpass . "' 
                      WHERE user_id='" . $_SESSION['uid'] . "'";
            if ($Con->query($upqry)) {
                ?>
                <script> 
                    alert("Password updated successfully");
                    window.location="MyProfile.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script> 
                alert("New password and Retype password do not match");
                window.location="ChangePassword.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script> 
            alert("Incorrect current password");
            window.location="ChangePassword.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Change Password</title>

<!-- 🌈 Modern Form Styling -->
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
        max-width: 450px;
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
        padding: 10px 0;
        font-size: 15px;
        color: #333;
    }

    input[type="password"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
    }

    input[type="password"]:focus {
        border-color: #2196f3;
        box-shadow: 0 0 5px rgba(33,150,243,0.3);
        outline: none;
    }

    input[type="submit"], input[type="reset"] {
        width: 48%;
        background: #2196f3;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px;
        font-size: 15px;
        cursor: pointer;
        transition: 0.3s;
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

    .actions {
        text-align: center;
        margin-top: 15px;
    }

    @media (max-width: 480px) {
        .form-card {
            padding: 25px;
        }

        td {
            font-size: 13px;
        }

        input[type="password"],
        input[type="submit"],
        input[type="reset"] {
            font-size: 13px;
        }
    }
</style>
</head>

<body>

<div class="form-card" style="margin-left:350px; margin-top:100px">
    <h2>🔐 Change Password</h2>
    <form id="form1" name="form1" method="post" action="">
      <table>
        <tr>
          <td>Current Password</td>
          <td><input type="password" name="txt_pass" id="txt_pass" placeholder="Enter current password" required /></td>
        </tr>
        <tr>
          <td>New Password</td>
          <td><input type="password" name="txt_newpass" id="txt_newpass" placeholder="Enter new password" required /></td>
        </tr>
        <tr>
          <td>Retype Password</td>
          <td><input type="password" name="txt_retypepass" id="txt_retypepass" placeholder="Re-enter new password" required /></td>
        </tr>
      </table>
      <div class="actions">
        <input type="submit" name="btn_submit" value="Change" />
        <input type="reset" value="Cancel" />
      </div>
    </form>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
