<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
session_start();

$userId = $_SESSION['uid'];

if (isset($_POST['btn_submit'])) {
    $content = $_POST['txt_content'];
    $todate = $_POST['txt_todate'];

    $insQry = "INSERT INTO tbl_booking (user_id, booking_content, booking_date, booking_todate, moderator_id) 
               VALUES ('$userId', '$content', CURDATE(), '$todate', '" . $_GET['mid'] . "')";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Request Submitted Successfully!");
            window.location = "MyRequest.php";
        </script>
        <?php
        exit();
    } 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Submit Request</title>

<!-- 🌈 Modern Request Page Styling -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        margin: 0;
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    .request-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 30px 35px;
        max-width: 500px;
        width: 100%;
        text-align: center;
        transition: 0.3s;
    }

    .request-card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    h1 {
        color: #2c3e50;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }

    td {
        padding: 10px 5px;
        font-size: 15px;
        color: #333;
    }

    td:first-child {
        text-align: right;
        font-weight: 500;
        color: #1976d2;
        width: 35%;
        padding-right: 10px;
    }

    textarea, input[type="date"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        resize: none;
        transition: 0.3s;
    }

    textarea:focus, input[type="date"]:focus {
        border-color: #2196f3;
        box-shadow: 0 0 5px rgba(33,150,243,0.3);
        outline: none;
    }

    input[type="submit"] {
        width: 100%;
        background: #2196f3;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 20px;
    }

    input[type="submit"]:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    @media (max-width: 480px) {
        .request-card {
            padding: 25px;
        }

        td {
            font-size: 13px;
        }

        h1 {
            font-size: 20px;
        }
    }
</style>
</head>

<body>

<div class="request-card" style="margin-left:350px; margin-top:100px">
    <h1>📩 Submit Your Request</h1>
    <form method="post">
        <table>
            <tr>
                <td>Content</td>
                <td><textarea name="txt_content" rows="4" placeholder="Write your request here..." required></textarea></td>
            </tr>
            <tr>
                <td>To Date</td>
                <td><input type="date" name="txt_todate" id="txt_todate" required min="<?php echo date('Y-m-d'); ?>"></td>
            </tr>
        </table>
        <input type="submit" name="btn_submit" value="🚀 Submit Request">
    </form>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
