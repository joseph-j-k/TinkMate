<?php
include("../Assets/Connection/connection.php");
session_start();

if (isset($_POST['btn_login'])) {
    $email = $_POST['txt_email'];
    $pass = $_POST['txt_pass'];

    // Moderator login (only verified moderators)
    $selmode = "SELECT * FROM tbl_moderator 
                WHERE moderator_email='" . $email . "' 
                AND moderator_password='" . $pass . "'";
    $mode = $Con->query($selmode);

    // Admin login
    $seladmin = "SELECT * FROM tbl_admin 
                 WHERE admin_email='" . $email . "' 
                 AND admin_password='" . $pass . "'";
    $ad = $Con->query($seladmin);

    // User login
    $seluser = "SELECT * FROM tbl_user 
                WHERE user_email='" . $email . "' 
                AND user_password='" . $pass . "'";
    $us = $Con->query($seluser);

    if ($data = $mode->fetch_assoc()) {
        if ($data['moderator_status'] == 1) {
            $_SESSION['mid'] = $data['moderator_id'];
            $_SESSION['mname'] = $data['moderator_name']; 
            header("location:../Moderator/HomePage.php"); 
            exit();
        } elseif ($data['moderator_status'] == 0) {
            echo "<script>alert('Your account is pending verification. Please wait for admin approval.'); window.location='Login.php';</script>";
        } elseif ($data['moderator_status'] == 2) {
            echo "<script>alert('Your account has been rejected. Please contact admin.'); window.location='Login.php';</script>";
        }
    } elseif ($data = $ad->fetch_assoc()) {
        $_SESSION['aid'] = $data['admin_id']; 
        $_SESSION['aname'] = $data['admin_name']; 
        header("location:../Admin/Dashboard.php");
        exit();
    } elseif ($data = $us->fetch_assoc()) {
        $_SESSION['uid'] = $data['user_id']; 
        $_SESSION['uname'] = $data['user_name']; 
        header("location:../User/HomePage.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password. Please try again.'); window.location='Login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Login</title>

<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        background: linear-gradient(135deg, #c9d6ff, #e2e2e2);
        display: flex;
        justify-content: center;
        align-items: center;
        animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.98); }
        to { opacity: 1; transform: scale(1); }
    }

    .login-container {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        width: 400px;
        padding: 40px 45px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .login-container::before {
        content: "";
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(120deg, #74b9ff, #a29bfe, #81ecec);
        transform: rotate(15deg);
        opacity: 0.15;
        z-index: 0;
    }

    .login-container:hover {
        box-shadow: 0 20px 45px rgba(0,0,0,0.25);
    }

    h2 {
        color: #2d3436;
        margin-bottom: 25px;
        font-weight: 700;
        z-index: 1;
        position: relative;
    }

    .form-group {
        text-align: left;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .form-group label {
        display: block;
        color: #333;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #ccc;
        outline: none;
        transition: 0.3s;
        font-size: 14px;
    }

    .form-group input:focus {
        border-color: #74b9ff;
        box-shadow: 0 0 5px rgba(116,185,255,0.5);
    }

    .btn-login {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #74b9ff, #0984e3);
        border: none;
        border-radius: 10px;
        color: #fff;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
        z-index: 1;
        position: relative;
    }

    .btn-login:hover {
        background: linear-gradient(135deg, #0984e3, #74b9ff);
        box-shadow: 0 5px 15px rgba(9,132,227,0.3);
    }

    .extra-links {
        margin-top: 20px;
        font-size: 14px;
        z-index: 1;
        position: relative;
    }

    .extra-links a {
        color: #0984e3;
        text-decoration: none;
        transition: 0.2s;
        font-weight: 500;
    }

    .extra-links a:hover {
        text-decoration: underline;
        color: #74b9ff;
    }

    @media (max-width: 480px) {
        .login-container {
            width: 90%;
            padding: 30px;
        }
    }
</style>
</head>

<body>
    <div class="login-container">
        <h2>Welcome Back 👋</h2>
        <form method="post" action="">
            <div class="form-group">
                <label for="txt_email">Email</label>
                <input type="email" name="txt_email" id="txt_email" placeholder="Enter your email" required />
            </div>
            <div class="form-group">
                <label for="txt_pass">Password</label>
                <input type="password" name="txt_pass" id="txt_pass" placeholder="Enter your password" required />
            </div>
            <input type="submit" name="btn_login" class="btn-login" value="Login" />
        </form>
        <div class="extra-links">
            <p>Don’t have an account? <br>
               <a href="UserRegistration.php">Register as User</a> | 
               <a href="ModeratorRegistration.php">Register as Moderator</a>
            </p>
        </div>
    </div>
</body>
</html>
