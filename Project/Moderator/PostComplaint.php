<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/connection.php");
session_start();

if(isset($_POST['btn_submit']))
{
    $title = $_POST['txt_title'];
    $complaint = $_POST['txt_complaint'];

    $insert = "INSERT INTO tbl_complaint(complaint_title, complaint_content, complaint_date, moderator_id)
               VALUES ('".$title."', '".$complaint."', CURDATE(), '".$_SESSION['mid']."')";
    if($Con->query($insert))
    {
        ?>
        <script>
        alert("Complaint submitted successfully");
        window.location="PostComplaint.php";
        </script>
        <?php
    }
}

if(isset($_GET['did']))
{
    $delqry = "DELETE FROM tbl_complaint WHERE complaint_id='".$_GET['did']."'";
    if($Con->query($delqry)) 
    {
        ?>
        <script>
        alert("Deleted successfully");
        window.location="PostComplaint.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Moderator Complaint</title>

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

    h2 {
        text-align: center;
        color: #1565c0;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .container {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        max-width: 800px;
        margin: 0 auto 40px auto;
        padding: 30px 40px;
        transition: 0.3s;
    }

    .container:hover {
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td, th {
        padding: 10px 8px;
        font-size: 15px;
        color: #333;
        vertical-align: middle;
        text-align: center;
    }

    td:first-child, th:first-child {
        width: 20%;
    }

    th {
        background: #1976d2;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    tr:nth-child(even) {
        background: #f4f8fb;
    }

    tr:hover {
        background: #e3f2fd;
        transition: 0.2s;
    }

    input[type="text"], textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #bbb;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
    }

    input[type="text"]:focus, textarea:focus {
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
        margin-top: 10px;
        transition: 0.3s;
    }

    input[type="submit"]:hover {
        background: #42a5f5;
        transform: translateY(-2px);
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

    span {
        font-weight: 500;
    }

    span[style*="color:red"] {
        color: #e53935 !important;
    }

    .table-container {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        max-width: 1000px;
        margin: 0 auto;
        padding: 25px 30px;
    }

    @media (max-width: 768px) {
        .container, .table-container {
            width: 90%;
            padding: 20px;
        }

        td, th {
            font-size: 13px;
            padding: 8px;
        }

        input[type="submit"] {
            width: 100%;
        }
    }
</style>
</head>

<body>

<h2>📨 Post Complaint</h2>
<div class="container">
<form method="post" action="">
  <table>
    <tr>
      <td><strong>Subject</strong></td>
      <td><input type="text" name="txt_title" id="txt_title" required /></td>
    </tr>
    <tr>
      <td><strong>Complaint</strong></td>
      <td><textarea name="txt_complaint" id="txt_complaint" rows="4" required></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
</form>
</div>

<h2>📋 My Complaints</h2>
<div class="table-container">
<table border="0" cellpadding="8">
  <tr>
    <th>Sl.no</th>
    <th>Subject</th>
    <th>Complaint</th>
    <th>Date</th>
    <th>Reply</th>
    <th>Action</th>
  </tr>
  <?php 
  $i=0;
  $sel = "SELECT * FROM tbl_complaint WHERE moderator_id='".$_SESSION['mid']."' ORDER BY complaint_date DESC";
  $rep = $Con->query($sel);
  
  if ($rep->num_rows > 0) {
      while($data = $rep->fetch_assoc()) {
          $i++;
  ?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $data['complaint_title']; ?></td>
      <td><?php echo $data['complaint_content']; ?></td>
      <td><?php echo $data['complaint_date']; ?></td>
      <td>
        <?php 
          if($data['complaint_status'] == 1) {
              echo "<span style='color:green'>" . $data['complaint_reply'] . "</span>";
          } else {
              echo "<span style='color:red'>Pending</span>";
          }
        ?>
      </td>
      <td>
        <a href="PostComplaint.php?did=<?php echo $data['complaint_id']; ?>" 
           onclick="return confirm('Are you sure you want to delete this complaint?');" class="a">Delete</a>
      </td>
    </tr>
  <?php
      }
  } else {
      echo "<tr><td colspan='6' style='text-align:center; color:#777;'>No complaints submitted yet.</td></tr>";
  }
  ?>	
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>