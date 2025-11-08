<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");

// ✅ ACCEPT moderator
if (isset($_GET['aid'])) {
    $moderatorId = $_GET['aid'];
    $upQry = "UPDATE tbl_moderator SET moderator_status=1 WHERE moderator_id='" . $moderatorId . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Moderator Verified Successfully");
            window.location = "ModeratorVerification.php";
        </script>
        <?php
    }
}

// ❌ REJECT moderator
if (isset($_GET['rid'])) {
    $moderatorId = $_GET['rid'];
    $upQry = "UPDATE tbl_moderator SET moderator_status=2 WHERE moderator_id='" . $moderatorId . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Moderator Rejected Successfully");
            window.location = "ModeratorVerification.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Moderator Verification</title>

<!-- 🌈 Stylish Admin Panel UI -->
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
        color: #2d3436;
        text-align: center;
        margin: 25px 0 15px;
        font-weight: 600;
        background: #2196f3;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        width: 100%;
        max-width: 1000px;
        box-shadow: 0 5px 15px rgba(33,150,243,0.2);
    }

    .card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 25px 30px;
        width: 100%;
        max-width: 1000px;
        margin-bottom: 40px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #ddd;
        font-size: 14px;
    }

    th {
        background-color: #2196f3;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f2f8ff;
    }

    tr:hover {
        background-color: #e3f2fd;
        transition: 0.2s;
    }

    img {
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    /* Buttons */
    a {
        text-decoration: none;
        color: #fff;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        margin: 2px;
        display: inline-block;
    }

    a:hover {
        opacity: 0.9;
        transform: scale(1.02);
    }

    .accept {
        background-color: #4CAF50;
    }

    .reject {
        background-color: #E53935;
    }

    .no-data {
        text-align: center;
        font-weight: 500;
        color: #636e72;
        padding: 10px 0;
    }

    @media (max-width: 768px) {
        h3 {
            font-size: 18px;
        }

        th, td {
            font-size: 12px;
            padding: 8px;
        }

        a {
            font-size: 12px;
            padding: 5px 10px;
        }
    }
</style>
</head>

<body>

<!-- 🟡 PENDING MODERATORS -->
<h3>Pending Moderator Verifications</h3>
<div class="card">
<table>
  <tr>
    <th>SI. No</th>
    <th>Name</th>
    <th>Email</th>
    <th>Qualification</th>
    <th>Brand</th>
    <th>Photo</th>
    <th>Proof</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_moderator m 
             INNER JOIN tbl_brand b ON m.brand_id = b.brand_id
             WHERE m.moderator_status = 0";
  $res = $Con->query($selQry);
  if ($res->num_rows > 0) {
      while ($data = $res->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['moderator_name']; ?></td>
            <td><?php echo $data['moderator_email']; ?></td>
            <td><?php echo $data['moderator_qualification']; ?></td>
            <td><?php echo $data['brand_name']; ?></td>
            <td><img src="../Assets/Files/Moderator/Photo/<?php echo $data['moderator_photo']; ?>" width="80"></td>
            <td><img src="../Assets/Files/Moderator/Proof/<?php echo $data['moderator_proof']; ?>" width="80"></td>
            <td>
              <a href="ModeratorVerification.php?aid=<?php echo $data['moderator_id']; ?>" class="accept"
                 onclick="return confirm('Are you sure you want to accept this moderator?');">Accept</a>
              <a href="ModeratorVerification.php?rid=<?php echo $data['moderator_id']; ?>" class="reject"
                 onclick="return confirm('Are you sure you want to reject this moderator?');">Reject</a>
            </td>
          </tr>
          <?php
      }
  } else {
      echo "<tr><td colspan='8' class='no-data'>No pending moderators</td></tr>";
  }
  ?>
</table>
</div>

<!-- 🟢 ACCEPTED MODERATORS -->
<h3>Accepted Moderators</h3>
<div class="card">
<table>
  <tr>
    <th>SI. No</th>
    <th>Name</th>
    <th>Email</th>
    <th>Qualification</th>
    <th>Brand</th>
    <th>Photo</th>
    <th>Proof</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_moderator m 
             INNER JOIN tbl_brand b ON m.brand_id = b.brand_id
             WHERE m.moderator_status = 1";
  $res = $Con->query($selQry);
  if ($res->num_rows > 0) {
      while ($data = $res->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['moderator_name']; ?></td>
            <td><?php echo $data['moderator_email']; ?></td>
            <td><?php echo $data['moderator_qualification']; ?></td>
            <td><?php echo $data['brand_name']; ?></td>
            <td><img src="../Assets/Files/Moderator/Photo/<?php echo $data['moderator_photo']; ?>" width="80"></td>
            <td><img src="../Assets/Files/Moderator/Proof/<?php echo $data['moderator_proof']; ?>" width="80"></td>
            <td>
              <a href="ModeratorVerification.php?rid=<?php echo $data['moderator_id']; ?>" class="reject"
                 onclick="return confirm('Are you sure you want to reject this moderator?');">Reject</a>
            </td>
          </tr>
          <?php
      }
  } else {
      echo "<tr><td colspan='8' class='no-data'>No accepted moderators</td></tr>";
  }
  ?>
</table>
</div>

<!-- 🔴 REJECTED MODERATORS -->
<h3>Rejected Moderators</h3>
<div class="card">
<table>
  <tr>
    <th>SI. No</th>
    <th>Name</th>
    <th>Email</th>
    <th>Qualification</th>
    <th>Brand</th>
    <th>Photo</th>
    <th>Proof</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_moderator m 
             INNER JOIN tbl_brand b ON m.brand_id = b.brand_id
             WHERE m.moderator_status = 2";
  $res = $Con->query($selQry);
  if ($res->num_rows > 0) {
      while ($data = $res->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['moderator_name']; ?></td>
            <td><?php echo $data['moderator_email']; ?></td>
            <td><?php echo $data['moderator_qualification']; ?></td>
            <td><?php echo $data['brand_name']; ?></td>
            <td><img src="../Assets/Files/Moderator/Photo/<?php echo $data['moderator_photo']; ?>" width="80"></td>
            <td><img src="../Assets/Files/Moderator/Proof/<?php echo $data['moderator_proof']; ?>" width="80"></td>
            <td>
              <a href="ModeratorVerification.php?aid=<?php echo $data['moderator_id']; ?>" class="accept"
                 onclick="return confirm('Are you sure you want to accept this moderator?');">Accept</a>
            </td>
          </tr>
          <?php
      }
  } else {
      echo "<tr><td colspan='8' class='no-data'>No rejected moderators</td></tr>";
  }
  ?>
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
