<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/connection.php");
session_start();

if(isset($_POST['btn_submit']))
{
    $title = $_POST['txt_title'];
    $complaint = $_POST['txt_complaint'];

    $insert = "INSERT INTO tbl_complaint(complaint_title, complaint_content, complaint_date, user_id)
               VALUES ('".$title."', '".$complaint."', CURDATE(), '".$_SESSION['uid']."')";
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
<title>User Complaint</title>

<!-- 🌈 Modern Page Styling -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        margin: 0;
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 20px;
        font-weight: 600;
    }

    /* Complaint Form Styling */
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

    input[type="text"],
    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
    }

    input:focus, textarea:focus {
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

    /* Complaint Table Styling */
    .table-container {
        background: #fff;
        max-width: 1000px;
        margin: 0 auto;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .table-container table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #2196f3;
        color: white;
        padding: 12px;
        text-align: center;
        text-transform: uppercase;
        font-size: 14px;
    }

    td {
        text-align: center;
        padding: 10px;
        border-bottom: 1px solid #e0e0e0;
    }

    tr:nth-child(even) {
        background-color: #f5f9ff;
    }

    tr:hover {
        background-color: #e3f2fd;
        transition: 0.3s;
    }

    .pending {
        color: #ff9800;
        font-weight: 600;
    }

    .replied {
        color: #4caf50;
        font-weight: 600;
    }

    .a {
        color: #2196f3;
        text-decoration: none;
        font-weight: 500;
    }

    .a:hover {
        text-decoration: underline;
        color: #1565c0;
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
    }
</style>
</head>

<body>

<h2>✉️ Post Complaint</h2>

<div class="form-card">
<form method="post" action="">
  <table>
    <tr>
      <td>Subject</td>
      <td><input type="text" name="txt_title" id="txt_title" required /></td>
    </tr>
    <tr>
      <td>Complaint</td>
      <td><textarea name="txt_complaint" id="txt_complaint" rows="5" required></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" value="📨 Submit Complaint" />
      </td>
    </tr>
  </table>
</form>
</div>

<h2>📋 My Complaints</h2>

<div class="table-container">
<table>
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
  $sel = "SELECT * FROM tbl_complaint WHERE user_id='".$_SESSION['uid']."' ORDER BY complaint_date DESC";
  $rep = $Con->query($sel);
  
  while($data = $rep->fetch_assoc())
  {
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
              echo "<span class='replied'>".$data['complaint_reply']."</span>";
          } else {
              echo "<span class='pending'>Pending...</span>";
          }
        ?>
      </td>
      <td><a href="PostComplaint.php?did=<?php echo $data['complaint_id']; ?>" class="a">🗑 Delete</a></td>
    </tr>
  <?php
  }
  ?>	
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
