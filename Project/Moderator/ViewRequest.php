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

// COMPLETED booking
if (isset($_GET['cid'])) {
    $bookingId = $_GET['cid'];
    $upQry = "UPDATE tbl_booking SET booking_status=3 WHERE booking_id='" . $bookingId . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Booking Completed Successfully");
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
<title>Moderator - View Requests</title>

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
        margin-bottom: 25px;
    }

    .table-container {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        max-width: 1100px;
        margin: 0 auto;
        padding: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        text-align: center;
        padding: 12px 8px;
        font-size: 15px;
        border-bottom: 1px solid #e0e0e0;
    }

    th {
        background: #1976d2;
        color: white;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    tr:nth-child(even) {
        background: #f4f8fb;
    }

    tr:hover {
        background: #e3f2fd;
        transition: 0.2s;
    }

    /* Buttons */
    a {
        text-decoration: none;
        padding: 7px 14px;
        border-radius: 6px;
        font-weight: 500;
        color: #fff;
        font-size: 14px;
        transition: 0.3s;
    }

    a:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }

    a.accept {
        background: #2e7d32;
    }

    a.reject {
        background: #d32f2f;
    }

    a.chat {
        background: #1565c0;
    }

    a.complete {
        background: #ff9800;
    }

    .status {
        font-weight: 600;
        color: #1976d2;
    }

    .status.accepted {
        color: #2e7d32;
    }

    .status.rejected {
        color: #d32f2f;
    }

    .status.completed {
        color: #ff9800;
    }

    @media (max-width: 768px) {
        .table-container {
            width: 95%;
            padding: 15px;
        }

        th, td {
            font-size: 13px;
            padding: 8px;
        }

        a {
            display: block;
            margin: 3px 0;
        }
    }
</style>
</head>

<body>

<h3>📋 My Booking Requests</h3>

<div class="table-container">
<table>
  <tr>
    <th>SI. No</th>
    <th>User Details</th>
    <th>Booking Date</th>
    <th>To Date</th>
    <th>Content</th>
    <th>Action</th>
  </tr>

  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_booking b
             INNER JOIN tbl_user u ON b.user_id = u.user_id
             WHERE b.moderator_id = '".$_SESSION['mid']."'";
  $res = $Con->query($selQry);

  if ($res->num_rows > 0) {
      while ($data = $res->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td>
                <strong><?php echo $data['user_name']; ?></strong><br>
                <small><?php echo $data['user_email']; ?></small>
            </td>
            <td><?php echo $data['booking_date']; ?></td>
            <td><?php echo $data['booking_todate']; ?></td>
            <td><?php echo $data['booking_content']; ?></td>
            <td>
              <?php
              if ($data['booking_status'] == 0) {
                  ?>
                  <a href="ViewRequest.php?aid=<?php echo $data['booking_id']; ?>" 
                     class="accept"
                     onclick="return confirm('Accept this booking?');">Accept</a>
                  <a href="ViewRequest.php?rid=<?php echo $data['booking_id']; ?>" 
                     class="reject"
                     onclick="return confirm('Reject this booking?');">Reject</a>
                  <?php
              } else if ($data['booking_status'] == 1) {
                  ?>
                  <span class="status accepted">Accepted</span><br>
                  <a href="Chat.php?uid=<?php echo $data['user_id']; ?>" class="chat">Chat</a>
                  <a href="ViewRequest.php?cid=<?php echo $data['booking_id']; ?>" class="complete"
                     onclick="return confirm('Mark this booking as completed?');">Mark Completed</a>
                  <?php
              } else if ($data['booking_status'] == 3) {
                  echo "<span class='status completed'>Completed</span>";
              } else {
                  echo "<span class='status rejected'>Rejected</span>";
              }
              ?>
            </td>
          </tr>
          <?php
      }
  } else {
      echo "<tr><td colspan='6' style='text-align:center; color:#777;'>No booking requests found.</td></tr>";
  }
  ?>
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>