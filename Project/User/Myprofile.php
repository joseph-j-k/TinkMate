<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/connection.php");
session_start();

$sel = "SELECT * 
        FROM tbl_user u 
        INNER JOIN tbl_place p ON u.place_id = p.place_id 
        INNER JOIN tbl_district d ON p.district_id = d.district_id 
        WHERE u.user_id='" . $_SESSION['uid'] . "'";
$row = $Con->query($sel);
$data = $row->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>My Profile</title>

<!-- 🌈 Modern Profile Page Styling -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        margin: 0;
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    .profile-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 30px;
        max-width: 450px;
        width: 100%;
        text-align: center;
        transition: 0.3s;
    }

    .profile-card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .profile-card img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #2196f3;
        margin-bottom: 15px;
    }

    h2 {
        color: #2c3e50;
        margin-bottom: 20px;
        font-weight: 600;
        font-size: 22px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    td {
        padding: 8px 5px;
        font-size: 15px;
        color: #333;
    }

    td:first-child {
        font-weight: 600;
        color: #1976d2;
        width: 40%;
        text-align: right;
        padding-right: 10px;
    }

    td:last-child {
        text-align: left;
        color: #2d3436;
    }

    .buttons {
        margin-top: 25px;
    }

    .buttons a {
        text-decoration: none;
        background: #2196f3;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        margin: 5px;
        display: inline-block;
        transition: 0.3s;
    }

    .buttons a:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    @media (max-width: 480px) {
        .profile-card {
            padding: 20px;
        }

        h2 {
            font-size: 18px;
        }

        td {
            font-size: 13px;
        }
    }
</style>
</head>

<body>

<div class="profile-card" style="margin-left:350px; margin-top:100px">
    <img src="../Assets/Files/UserPhotos/<?php echo $data['user_photo']; ?>" alt="Profile Photo" />
    <h2><?php echo $data['user_name']; ?></h2>

    <table>
        <tr>
            <td>Email:</td>
            <td><?php echo $data['user_email']; ?></td>
        </tr>
        <tr>
            <td>Contact:</td>
            <td><?php echo $data['user_contact']; ?></td>
        </tr>
        <tr>
            <td>Address:</td>
            <td><?php echo $data['user_address']; ?></td>
        </tr>
        <tr>
            <td>District:</td>
            <td><?php echo $data['district_name']; ?></td>
        </tr>
        <tr>
            <td>Place:</td>
            <td><?php echo $data['place_name']; ?></td>
        </tr>
    </table>

    <div class="buttons">
        <a href="EditProfile.php">✏️ Edit Profile</a>
        <a href="ChangePassword.php" style="background:#636e72;">🔑 Change Password</a>
    </div>
</div>

</body>
</html>
<?php include("Foot.php"); ?>