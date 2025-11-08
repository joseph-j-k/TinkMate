<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
session_start();

$moderatorId = $_SESSION['mid'];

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

    $insQry = "INSERT INTO tbl_feedback (moderator_id, feedback_content, feedback_date) 
               VALUES ('$moderatorId', '$content', CURDATE())";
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
<title>Moderator Feedback</title>

<!-- 🌈 Modern Blue-White Theme -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
        color: #333;
    }

    h3 {
        text-align: center;
        color: #1565c0;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .container {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        max-width: 700px;
        margin: 0 auto 40px auto;
        padding: 30px;
        transition: 0.3s;
    }

    .container:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 10px 5px;
        font-size: 15px;
        color: #333;
        vertical-align: middle;
    }

    td:first-child {
        color: #1565c0;
        font-weight: 600;
        width: 30%;
    }

    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #bbb;
        border-radius: 8px;
        font-size: 14px;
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
        padding: 10px 25px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: 0.3s;
        display: inline-block;
        margin-top: 10px;
    }

    input[type="submit"]:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    hr {
        border: none;
        height: 1px;
        background: #ccc;
        margin: 40px 0;
    }

    /* Feedback List */
    .list-container {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        max-width: 900px;
        margin: 0 auto;
        padding: 20px 30px;
    }

    table.list {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .list th {
        background: #1976d2;
        color: #fff;
        padding: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .list td {
        text-align: center;
        padding: 10px;
        border-bottom: 1px solid #eee;
    }

    .list tr:nth-child(even) {
        background: #f4f8fb;
    }

    .list tr:hover {
        background: #e3f2fd;
    }

    .a {
        text-decoration: none;
        background: #e53935;
        color: #fff;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: 0.3s;
    }

    .a:hover {
        background: #f44336;
        transform: scale(1.05);
    }

    .no-data {
        text-align: center;
        color: #777;
        font-style: italic;
        padding: 15px;
    }

    @media (max-width: 768px) {
        .container, .list-container {
            width: 90%;
            padding: 20px;
        }

        td:first-child {
            width: 100%;
            text-align: left;
        }

        .list th, .list td {
            font-size: 13px;
            padding: 8px;
        }
    }
</style>
</head>

<body>

<h3>💬 Provide Your Feedback</h3>
<div class="container">
<form method="post">
  <table>
    <tr>
      <td>Feedback</td>
      <td><textarea name="txt_content" rows="4" required></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" value="Submit Feedback">
      </td>
    </tr>
  </table>
</form>
</div>

<hr>

<h3>📋 My Feedback History</h3>
<div class="list-container">
<table class="list">
  <tr>
    <th>SI.NO</th>
    <th>Date</th>
    <th>Feedback Content</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_feedback WHERE moderator_id='$moderatorId' ORDER BY feedback_date DESC";
  $result = $Con->query($selQry);
  if ($result->num_rows > 0) {
      while ($data = $result->fetch_assoc()) {
          $i++;
  ?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $data['feedback_date']; ?></td>
    <td style="text-align:left;"><?php echo $data['feedback_content']; ?></td>
    <td>
      <a href="FeedBack.php?del_id=<?php echo $data['feedback_id']; ?>" 
         onclick="return confirm('Are you sure you want to delete this feedback?');" class="a">Delete</a>
    </td>
  </tr>
  <?php
      }
  } else {
      echo "<tr><td colspan='4' class='no-data'>No Feedback Found</td></tr>";
  }
  ?>
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>