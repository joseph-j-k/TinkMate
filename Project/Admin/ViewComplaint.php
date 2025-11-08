<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>View Complaints</title>

<!-- 🌈 Modern Styling -->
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
        color: #2d3436;
        background: #2196f3;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        width: 100%;
        max-width: 800px;
        box-shadow: 0 5px 15px rgba(33,150,243,0.2);
        margin-left:100px
    }

    .card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 25px 30px;
        width: 100%;
        max-width: 1000px;
        margin-top: 30px;
        transition: 0.3s;
    }

    .card:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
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

    .a {
        text-decoration: none;
        color: #2196f3;
        font-weight: 500;
        transition: 0.3s;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .a:hover {
        background-color: #2196f3;
        color: white;
    }

    .section-divider {
        border: 0;
        border-top: 3px solid #90caf9;
        width: 80%;
        margin: 40px auto;
        border-radius: 10px;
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

<!-- 🌟 User Pending Complaints -->
<h2>User Complaints - Pending</h2>
<div class="card">
  <table>
    <tr>
      <th>SI.NO</th>
      <th>User Name</th>
      <th>Email</th>
      <th>Title</th>
      <th>Content</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selqry = "SELECT * 
              FROM tbl_complaint c 
              INNER JOIN tbl_user u ON c.user_id = u.user_id 
              WHERE c.complaint_status = 0
              ORDER BY c.complaint_date DESC";
    $result = $Con->query($selqry);
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td align="center"><?php echo $i ?></td>
          <td><?php echo $data['user_name'] ?></td>
          <td><?php echo $data['user_email'] ?></td>
          <td><?php echo $data['complaint_title'] ?></td>
          <td><?php echo $data['complaint_content'] ?></td>
          <td align="center"><a href="Reply.php?cid=<?php echo $data['complaint_id'] ?>" class="a">✉️ Reply</a></td>
        </tr>
        <?php
    }
    if ($i == 0) {
        echo "<tr><td colspan='6' align='center'>No pending complaints</td></tr>";
    }
    ?>
  </table>
</div>

<!-- 🌟 User Replied Complaints -->
<h2>User Complaints - Replied</h2>
<div class="card">
  <table>
    <tr>
      <th>SI.NO</th>
      <th>User Name</th>
      <th>Email</th>
      <th>Title</th>
      <th>Content</th>
      <th>Reply</th>
    </tr>
    <?php
    $i = 0;
    $selqry = "SELECT * 
              FROM tbl_complaint c 
              INNER JOIN tbl_user u ON c.user_id = u.user_id 
              WHERE c.complaint_status = 1
              ORDER BY c.complaint_date DESC";
    $result = $Con->query($selqry);
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td align="center"><?php echo $i ?></td>
          <td><?php echo $data['user_name'] ?></td>
          <td><?php echo $data['user_email'] ?></td>
          <td><?php echo $data['complaint_title'] ?></td>
          <td><?php echo $data['complaint_content'] ?></td>
          <td><?php echo $data['complaint_reply'] ?></td>
        </tr>
        <?php
    }
    if ($i == 0) {
        echo "<tr><td colspan='6' align='center'>No replied complaints</td></tr>";
    }
    ?>
  </table>
</div>

<hr class="section-divider">

<!-- 🌟 Moderator Pending Complaints -->
<h2>Moderator Complaints - Pending</h2>
<div class="card">
  <table>
    <tr>
      <th>SI.NO</th>
      <th>Moderator Name</th>
      <th>Email</th>
      <th>Title</th>
      <th>Content</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selqry = "SELECT * 
              FROM tbl_complaint c 
              INNER JOIN tbl_moderator m ON c.moderator_id = m.moderator_id
              INNER JOIN tbl_brand b ON m.brand_id = b.brand_id
              WHERE c.complaint_status = 0
              ORDER BY c.complaint_date DESC";
    $result = $Con->query($selqry);
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td align="center"><?php echo $i ?></td>
          <td><?php echo $data['moderator_name'] ?></td>
          <td><?php echo $data['moderator_email'] ?></td>
          <td><?php echo $data['complaint_title'] ?></td>
          <td><?php echo $data['complaint_content'] ?></td>
          <td align="center"><a href="Reply.php?cid=<?php echo $data['complaint_id'] ?>" class="a">✉️ Reply</a></td>
        </tr>
        <?php
    }
    if ($i == 0) {
        echo "<tr><td colspan='6' align='center'>No pending moderator complaints</td></tr>";
    }
    ?>
  </table>
</div>

<!-- 🌟 Moderator Replied Complaints -->
<h2>Moderator Complaints - Replied</h2>
<div class="card">
  <table>
    <tr>
      <th>SI.NO</th>
      <th>Moderator Name</th>
      <th>Email</th>
      <th>Title</th>
      <th>Content</th>
      <th>Reply</th>
    </tr>
    <?php
    $i = 0;
    $selqry = "SELECT * 
              FROM tbl_complaint c 
              INNER JOIN tbl_moderator m ON c.moderator_id = m.moderator_id
              INNER JOIN tbl_brand b ON m.brand_id = b.brand_id
              WHERE c.complaint_status = 1
              ORDER BY c.complaint_date DESC";
    $result = $Con->query($selqry);
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td align="center"><?php echo $i ?></td>
          <td><?php echo $data['moderator_name'] ?></td>
          <td><?php echo $data['moderator_email'] ?></td>
          <td><?php echo $data['complaint_title'] ?></td>
          <td><?php echo $data['complaint_content'] ?></td>
          <td><?php echo $data['complaint_reply'] ?></td>
        </tr>
        <?php
    }
    if ($i == 0) {
        echo "<tr><td colspan='6' align='center'>No replied moderator complaints</td></tr>";
    }
    ?>
  </table>
</div>

</body>
</html>

<?php include("Foot.php"); ?>
