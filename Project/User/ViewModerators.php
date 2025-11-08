<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>View Moderator</title>
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" crossorigin="anonymous"/>

<!-- 🌈 Modern Clean Styling -->
<style>
    * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    h3 {
        text-align: center;
        color: #2c3e50;
        font-weight: 600;
        margin-top: 30px;
        margin-bottom: 20px;
        font-size: 26px;
    }

    /* Filter Section */
    form {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 30px;
    }

    select {
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 14px;
        transition: 0.3s;
    }

    select:focus {
        border-color: #2196f3;
        box-shadow: 0 0 5px rgba(33,150,243,0.3);
        outline: none;
    }

    label {
        font-weight: 600;
        color: #2c3e50;
        font-size: 15px;
    }

    /* Table Container */
    .table-container {
        background: #fff;
        max-width: 1200px;
        margin: 0 auto;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: 0.3s;
    }

    .table-container:hover {
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 15px;
    }

    th {
        background: #2196f3;
        color: white;
        padding: 12px;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
        text-align: center;
    }

    td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #e0e0e0;
        color: #333;
    }

    tr:nth-child(even) {
        background-color: #f5f9ff;
    }

    tr:hover {
        background-color: #e3f2fd;
        transition: 0.3s;
    }

    .img {
        border-radius: 10px;
        border: 2px solid #2196f3;
        width: 80px;
        height: 80px;
        object-fit: cover;
        transition: 0.3s;
    }

    .img:hover {
        transform: scale(1.05);
    }

    .rating-stars {
        font-size: 18px;
        margin-bottom: 5px;
    }

    .rating-text {
        font-size: 13px;
        color: #555;
    }

    .a {
        text-decoration: none;
        background: #2196f3;
        color: white;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 500;
        transition: 0.3s;
    }

    .a:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    /* Responsive Design */
    @media (max-width: 900px) {
        th, td {
            font-size: 13px;
            padding: 8px;
        }

        .img {
            width: 60px;
            height: 60px;
        }
    }

    @media (max-width: 600px) {
        .table-container {
            width: 95%;
        }

        form {
            flex-direction: column;
            gap: 10px;
        }

        select {
            width: 100%;
        }

        .a {
            padding: 6px 10px;
            font-size: 13px;
        }
    }
</style>
</head>

<body>
<form action="" method="post">
    <label for="sel_brand">Brand:</label>
    &nbsp;
    <select name="sel_brand" id="sel_brand" onchange="getmoderator(this.value)">
        <option value="">-- Select Brand --</option>
        <?php
        $sel = "SELECT * FROM tbl_brand";
        $res = $Con->query($sel);
        while ($data = $res->fetch_assoc()) {
            echo "<option value='{$data['brand_id']}'>{$data['brand_name']}</option>";
        }
        ?>
    </select>
</form>

<h3>👥 View Moderators</h3>

<div id="result">
<div class="table-container">
<table>
  <tr>
    <th>SI. No</th>
    <th>Photo</th>
    <th>Name</th>
    <th>Email</th>
    <th>Qualification</th>
    <th>Brand</th>
    <th>Rating</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_moderator m 
             INNER JOIN tbl_brand b ON m.brand_id = b.brand_id
             WHERE m.moderator_status = 1";
  $res = $Con->query($selQry);
  while ($data = $res->fetch_assoc()) {
      $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><img src="../Assets/Files/Moderator/Photo/<?php echo $data['moderator_photo']; ?>" class="img"></td>
        <td><strong><?php echo $data['moderator_name']; ?></strong></td>
        <td><?php echo $data['moderator_email']; ?></td>
        <td><?php echo $data['moderator_qualification']; ?></td>
        <td><?php echo $data['brand_name']; ?></td>
        <td>
        <?php
        $average_rating = 0;
        $total_review = 0;
        $query = "SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE moderator_id = '" . $data["moderator_id"] . "'";
        $result = $Con->query($query)->fetch_assoc();
        if($result['count_rate']>0)
        {
            $average_rating = $result['avg_rate'];
            $total_review = $result['count_rate'];
        }
        ?>
        <div class="rating-stars">
          <?php
            $full_stars = floor($average_rating);
            $decimal_part = $average_rating - $full_stars;
            for ($s = 1; $s <= 5; $s++) {
                if ($s <= $full_stars) { echo '<i class="fas fa-star" style="color:#FFC107;"></i>'; }
                else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { echo '<i class="fas fa-star-half-alt" style="color:#FFC107;"></i>'; }
                else { echo '<i class="far fa-star" style="color:#ccc;"></i>'; }
            }
          ?>
        </div>
        <div class="rating-text">
            <?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?>
        </div>
        </td>
        <td>
          <a href="Request.php?mid=<?php echo $data['moderator_id']; ?>" 
             onclick="return confirm('Are you sure you want to book this moderator?');" class="a">Book Now</a>
        </td>
      </tr>
      <?php
  }
  ?>
</table>
</div>
</div>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getmoderator(bid) {
    $.ajax({
        url: "../Assets/AjaxPages/AjaxModerator.php?bid=" + bid,
        success: function(result) {
            $("#result").html(result);
        }
    });
}
</script>

</body>
</html>
<?php include("Foot.php"); ?>
