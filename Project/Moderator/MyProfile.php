<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/connection.php");
session_start();

$sel = "SELECT m.*, b.brand_name 
        FROM tbl_moderator m 
        INNER JOIN tbl_brand b ON m.brand_id = b.brand_id 
        WHERE m.moderator_id='" . $_SESSION['mid'] . "'";
$row = $Con->query($sel);
$data = $row->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Moderator Profile</title>

<!-- 🌈 Modern Blue-White Theme -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    .profile-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        max-width: 450px;
        width: 100%;
        margin: 60px auto;
        padding: 30px;
        text-align: center;
        transition: 0.3s;
    }

    .profile-card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .profile-card img.profile {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        border: 4px solid #2196f3;
        object-fit: cover;
        margin-bottom: 15px;
        transition: 0.3s;
    }

    .profile-card img.profile:hover {
        transform: scale(1.05);
    }

    h2 {
        text-align: center;
        color: #1565c0;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    td {
        padding: 10px 5px;
        color: #333;
        font-size: 15px;
        text-align: left;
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

    img.proof {
        width: 100px;
        height: 100px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid #90caf9;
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

    .buttons a.secondary {
        background: #636e72;
    }

    @media (max-width: 480px) {
        .profile-card {
            padding: 20px;
        }

        h2 {
            font-size: 20px;
        }

        td {
            font-size: 13px;
        }

        td:first-child {
            width: 35%;
        }
    }
</style>
</head>

<body>
<div class="profile-card">
    <img src="../Assets/Files/Moderator/Photo/<?php echo $data['moderator_photo']; ?>" class="profile" alt="Profile Photo">
    <h2><?php echo $data['moderator_name']; ?></h2>

    <table>
        <tr>
            <td>Email:</td>
            <td><?php echo $data['moderator_email']; ?></td>
        </tr>
        <tr>
            <td>Brand:</td>
            <td><?php echo $data['brand_name']; ?></td>
        </tr>
        <tr>
            <td>Qualification:</td>
            <td><?php echo $data['moderator_qualification']; ?></td>
        </tr>
        <tr>
            <td>Proof:</td>
            <td>
                <img src="../Assets/Files/Moderator/Proof/<?php echo $data['moderator_proof']; ?>" class="proof" alt="Proof Image">
            </td>
        </tr>
    </table>

    <div class="buttons">
        <a href="EditProfile.php">✏️ Edit Profile</a>
        <a href="ChangePassword.php" class="secondary">🔑 Change Password</a>
    </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>
