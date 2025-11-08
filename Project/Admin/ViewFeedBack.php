<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");

$selQry = "SELECT * 
           FROM tbl_feedback f
           LEFT JOIN tbl_user u ON f.user_id = u.user_id
           LEFT JOIN tbl_moderator m ON f.moderator_id = m.moderator_id
           ORDER BY f.feedback_date DESC";
$res = $Con->query($selQry);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Feedback - Admin</title>

<!-- 🌈 Modern Admin Theme -->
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
        color: #2d3436;
        background: #2196f3;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        width: 100%;
        max-width: 800px;
        box-shadow: 0 5px 15px rgba(33,150,243,0.2);
        margin-bottom: 30px;
        margin-left:100px
    }

    .card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 25px 30px;
        width: 100%;
        max-width: 1000px;
        transition: 0.3s;
    }

    .card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        padding: 10px 8px;
        text-align: left;
        font-size: 14px;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #2196f3;
        color: white;
        text-align: center;
    }

    tr:nth-child(even) {
        background-color: #f2f8ff;
    }

    tr:hover {
        background-color: #e3f2fd;
        transition: 0.2s;
    }

    td {
        color: #333;
    }

    .no-data {
        text-align: center;
        font-weight: 500;
        color: #636e72;
        padding: 15px 0;
    }

    @media (max-width: 768px) {
        .card {
            padding: 20px;
            width: 95%;
        }

        h2 {
            font-size: 18px;
        }

        th, td {
            font-size: 12px;
            padding: 8px;
        }
    }
</style>
</head>

<body>

<h2>🗣️ User & Moderator Feedbacks</h2>

<div class="card">
  <table>
    <tr>
      <th>#</th>
      <th>From</th>
      <th>Type</th>
      <th>Feedback</th>
      <th>Date</th>
    </tr>
    <?php
    $i = 1;
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $from = $row['user_name'] ?: $row['moderator_name'];
            $type = $row['user_id'] ? "User" : "Moderator";
            ?>
            <tr>
              <td align="center"><?php echo $i++; ?></td>
              <td><?php echo htmlspecialchars($from); ?></td>
              <td align="center"><?php echo $type; ?></td>
              <td><?php echo htmlspecialchars($row['feedback_content']); ?></td>
              <td align="center"><?php echo date("d M Y", strtotime($row['feedback_date'])); ?></td>
            </tr>
            <?php
        }
    } else {
        echo "<tr><td colspan='5' class='no-data'>No feedbacks available</td></tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
