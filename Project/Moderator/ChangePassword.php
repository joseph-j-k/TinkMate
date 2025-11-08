<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $currentpass = $_POST['txt_pass'];
    $newpass = $_POST['txt_newpass'];
    $retype = $_POST['txt_retypepass'];

    // Fetch current moderator password
    $selqry = "SELECT * FROM tbl_moderator WHERE moderator_id='" . $_SESSION['mid'] . "'";
    $row = $Con->query($selqry);
    $data = $row->fetch_assoc();
    $oldpass = $data['moderator_password'];

    if ($currentpass == $oldpass) {
        if ($newpass == $retype) {
            $upqry = "UPDATE tbl_moderator 
                      SET moderator_password='" . $newpass . "' 
                      WHERE moderator_id='" . $_SESSION['mid'] . "'";
            if ($Con->query($upqry)) {
                ?>
                <script>
                    alert("Password updated successfully");
                    window.location = "MyProfile.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                alert("New password and Retype password do not match");
                window.location = "ChangePassword.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            alert("Incorrect current password");
            window.location = "ChangePassword.php";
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

<!-- 🌈 Modern Blue-White Styling -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    .password-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 400px;
        padding: 35px;
        transition: 0.3s;
        text-align: center;
    }

    .password-card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    h2 {
        color: #1565c0;
        font-size: 24px;
        margin-bottom: 25px;
        font-weight: 600;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 10px 0;
        text-align: left;
        color: #333;
        font-size: 15px;
        font-weight: 500;
    }

    input[type="password"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #bbb;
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

    input[type="submit"]:hover, input[type="reset"]:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    input[type="reset"] {
        background: #636e72;
    }

    @media (max-width: 480px) {
        .password-card {
            width: 90%;
            padding: 25px;
        }

        h2 {
            font-size: 20px;
        }

        td {
            font-size: 13px;
        }
    }
</style>
</head>

<body>
<div class="password-card" style="margin-left: 390px; margin-top: 50px">
    <h2>🔑 Change Password</h2>
    <form id="form1" name="form1" method="post" action="">
      <table>
        <tr>
          <td>Current Password</td>
        </tr>
        <tr>
          <td><input type="password" name="txt_pass" id="txt_pass" required /></td>
        </tr>
        <tr>
          <td>New Password</td>
        </tr>
        <tr>
          <td><input type="password" name="txt_newpass" id="txt_newpass" required /></td>
        </tr>
        <tr>
          <td>Retype Password</td>
        </tr>
        <tr>
          <td><input type="password" name="txt_retypepass" id="txt_retypepass" required /></td>
        </tr>
        <tr>
          <td align="center">
            <input type="submit" name="btn_submit" value="Change Password" />
            <input type="reset" value="Cancel" />
          </td>
        </tr>
      </table>
    </form>
</div>
</body>
</html>
<?php include("Foot.php"); ?>