<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
session_start();

if(!isset($_SESSION['uid'])) {
    header("location:../Login/Login.php");
    exit;
}

$uid = $_SESSION['uid'];

// Fetch all communities with their brand
$sel = "SELECT c.*, b.brand_name 
        FROM tbl_community c 
        INNER JOIN tbl_brand b ON c.brand_id = b.brand_id";
$res = $Con->query($sel);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Communities</title>

<!-- 🌈 Elegant Blue Theme Styling -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    h2 {
        text-align: center;
        color: #2c3e50;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 30px;
    }

    .table-container {
        background: #fff;
        max-width: 1000px;
        margin: 0 auto;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: 0.3s;
    }

    .table-container:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background-color: #2196f3;
        color: white;
        padding: 12px;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
        text-align: center;
    }

    td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #e0e0e0;
        font-size: 15px;
        color: #333;
    }

    tr:nth-child(even) {
        background-color: #f5f9ff;
    }

    tr:hover {
        background-color: #e3f2fd;
        transition: 0.3s;
    }

    .img {
        border-radius: 10px;
        border: 2px solid #2196f3;
        transition: 0.3s;
    }

    .img:hover {
        transform: scale(1.1);
    }

    .a {
        text-decoration: none;
        background: #2196f3;
        color: white;
        padding: 7px 14px;
        border-radius: 8px;
        font-weight: 500;
        transition: 0.3s;
        display: inline-block;
    }

    .a:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    td:nth-child(5) {
        text-align: justify;
    }

    @media (max-width: 768px) {
        h2 {
            font-size: 22px;
        }

        th, td {
            padding: 10px;
            font-size: 13px;
        }

        .img {
            width: 45px;
            height: 45px;
        }
    }
</style>
</head>

<body>

<h2>🌐 Available Communities</h2>

<div class="table-container">
<table>
    <tr>
        <th>Sl. No</th>
        <th>Logo</th>
        <th>Community Name</th>
        <th>Brand</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    <?php 
    if($res->num_rows > 0) { 
        $i = 0;
        while($row = $res->fetch_assoc()) { 
            $i++;
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><img src="../Assets/Files/Community/<?php echo $row['community_logo']; ?>" width="60" height="60" class="img"></td>
        <td><strong><?php echo $row['community_name']; ?></strong></td>
        <td><?php echo $row['brand_name']; ?></td>
        <td><?php echo $row['community_description']; ?></td>
        <td><a href="UserCommunity.php?cid=<?php echo $row['community_id']; ?>" class="a">Enter Chat 💬</a></td>
    </tr>
    <?php 
        } 
    } else { ?>
    <tr>
        <td colspan="6" align="center" style="color:#777;">No communities available right now.</td>
    </tr>
    <?php } ?>
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>