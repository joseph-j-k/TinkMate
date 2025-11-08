<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
session_start();
// ACCEPT booking
if (isset($_GET['aid'])) {
    $bookingId = $_GET['aid'];
    $upQry = "UPDATE tbl_booking SET booking_status=1 WHERE booking_id='" . $bookingId . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Booking Verified Successfully");
            window.location = "ViewRequest.php";
        </script>
        <?php
    }
}

// REJECT booking
if (isset($_GET['rid'])) {
    $bookingId = $_GET['rid'];
    $upQry = "UPDATE tbl_booking SET booking_status=2 WHERE booking_id='" . $bookingId . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Booking Rejected Successfully");
            window.location = "ViewRequest.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>My Requests</title>

<!-- 🌈 Modern UI Styling -->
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
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 30px;
    }

    table {
        border-collapse: collapse;
        width: 90%;
        margin: 0 auto;
        background-color: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 15px;
        text-align: center;
        font-size: 15px;
    }

    th {
        background-color: #2196f3;
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    tr:nth-child(even) {
        background-color: #f5f9ff;
    }

    tr:hover {
        background-color: #e3f2fd;
        transition: 0.3s;
    }

    td {
        color: #333;
    }

    /* Status text styles */
    td span.status {
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .accepted {
        background-color: #d4edda;
        color: #155724;
    }

    .completed {
        background-color: #cce5ff;
        color: #004085;
    }

    .rejected {
        background-color: #f8d7da;
        color: #721c24;
    }

    /* Links */
    .a {
        text-decoration: none;
        color: #2196f3;
        font-weight: 500;
        transition: 0.3s;
    }

    .a:hover {
        color: #1565c0;
        text-decoration: underline;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        table {
            width: 100%;
            font-size: 13px;
        }

        th, td {
            padding: 10px;
        }

        h3 {
            font-size: 22px;
        }
    }
</style>
</head>

<body>

<h3>📋 My Requests</h3>

<table border="1" cellpadding="5">
  <tr>
    <th>SI. No</th>
    <th>Moderator Details</th>
    <th>Booking Date</th>
    <th>Booking ToDate</th>
    <th>Booking Content</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_booking b
             INNER JOIN tbl_moderator u ON b.moderator_id= b.moderator_id
             WHERE b.user_id= '".$_SESSION['uid']."'";
  $res = $Con->query($selQry);
  while ($data = $res->fetch_assoc()) {
      $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td>
            <strong><?php echo $data['moderator_name']; ?></strong><br>
            <small><?php echo $data['moderator_email']; ?></small>
        </td>
        <td><?php echo $data['booking_date']; ?></td>
        <td><?php echo $data['booking_todate']; ?></td>
        <td><?php echo $data['booking_content']; ?></td>
        
        <td>
          <?php
          if($data['booking_status'] == 0)
          {
            echo "<span class='status pending'>Pending...</span>";
          }
          else if($data['booking_status'] == 1)
          {
            echo "<span class='status accepted'>Accepted</span><br>";
            ?>
            <a href="Chat.php?mid=<?php echo $data['moderator_id']?>" class="a">💬 Chat</a>
            <?php
          }
          else if($data['booking_status'] == 3)
          {
            echo "<span class='status completed'>Completed</span><br>";
            ?>
            <a href="Rating.php?mid=<?php echo $data['moderator_id']?>" class="a">⭐ Rate</a>
            <?php
          }
          else
          {
            echo "<span class='status rejected'>Rejected</span>";
          }
          ?>
        </td>
      </tr>
      <?php
  }
  ?>
</table>

</body>
</html>
<?php include("Foot.php"); ?>