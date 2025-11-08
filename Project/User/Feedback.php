<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
session_start();

$userId = $_SESSION['uid'];

if (isset($_GET['del_id'])) {
    $feedbackId = $_GET['del_id'];
    $delQry = "DELETE FROM tbl_feedback WHERE feedback_id='$feedbackId'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Feedback Deleted Successfully!");
            window.location = "FeedBack.php";
        </script>
        <?php
        exit();
    }
}

if (isset($_POST['btn_submit'])) {
    $content = $_POST['txt_content'];

    $insQry = "INSERT INTO tbl_feedback (user_id, feedback_content, feedback_date) 
               VALUES ('$userId', '$content', CURDATE())";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Feedback Submitted Successfully!");
            window.location = "FeedBack.php";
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
<title>Feedback</title>

<!-- 🌈 Modern Blue-White Design -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        margin: 0;
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    h3 {
        text-align: center;
        color: #2c3e50;
        font-size: 26px;
        font-weight: 600;
        margin-bottom: 25px;
    }

    /* Feedback Form Card */
    .form-card {
        background: #fff;
        max-width: 600px;
        margin: 0 auto 40px;
        padding: 25px 35px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .form-card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 10px;
        font-size: 15px;
        color: #333;
    }

    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        resize: none;
        transition: 0.3s;
    }

    textarea:focus {
        border-color: #2196f3;
        box-shadow: 0 0 5px rgba(33,150,243,0.3);
        outline: none;
    }

    input[type="submit"] {
        background: #2196f3;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }

    input[type="submit"]:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    /* Feedback History Table */
    .table-container {
        background: #fff;
        max-width: 900px;
        margin: 0 auto;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: 0.3s;
    }

    .table-container:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    th {
        background-color: #2196f3;
        color: #fff;
        padding: 12px;
        text-transform: uppercase;
        font-size: 14px;
        text-align: center;
    }

    td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #e0e0e0;
    }

    tr:nth-child(even) {
        background-color: #f5f9ff;
    }

    tr:hover {
        background-color: #e3f2fd;
        transition: 0.3s;
    }

    a {
        color: #2196f3;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    a:hover {
        color: #1565c0;
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .form-card, .table-container {
            width: 95%;
            padding: 20px;
        }

        th, td {
            font-size: 13px;
            padding: 8px;
        }

        h3 {
            font-size: 22px;
        }
    }
</style>
</head>

<body>

<h3>💬 Provide Your Feedback</h3>

<div class="form-card">
<form method="post">
  <table>
    <tr>
      <td style="width:25%; font-weight:600;">Feedback</td>
      <td><textarea name="txt_content" rows="5" required></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" value="📨 Submit Feedback">
      </td>
    </tr>
  </table>
</form>
</div>

<h3>📜 My Feedback History</h3>

<div class="table-container">
<table>
  <tr>
    <th>SI.NO</th>
    <th>Date</th>
    <th>Feedback Content</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_feedback WHERE user_id='$userId' ORDER BY feedback_date DESC";
  $result = $Con->query($selQry);
  if ($result->num_rows > 0) {
      while ($data = $result->fetch_assoc()) {
          $i++;
  ?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $data['feedback_date']; ?></td>
    <td><?php echo $data['feedback_content']; ?></td>
    <td>
      <a href="FeedBack.php?del_id=<?php echo $data['feedback_id']; ?>" 
         onclick="return confirm('Are you sure you want to delete this feedback?');">🗑 Delete</a>
    </td>
  </tr>
  <?php
      }
  } else {
      echo "<tr><td colspan='4' align='center' style='color:#777;'>No Feedback Found</td></tr>";
  }
  ?>
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>