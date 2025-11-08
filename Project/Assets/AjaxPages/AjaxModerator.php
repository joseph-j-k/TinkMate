<?php
include("../Connection/Connection.php");
 $selQry = "SELECT * FROM tbl_moderator m 
             INNER JOIN tbl_brand b ON m.brand_id = b.brand_id
             WHERE m.moderator_status = 1 AND m.brand_id=".$_GET['bid'];


  



  $res = $Con->query($selQry);




  if($res->num_rows>0)
  {

 
?>
<table border="1" cellpadding="5">
  <tr>
    <th>SI. No</th>
    <th>Name</th>
    <th>Email</th>
    <th>Qualification</th>
    <th>Brand</th>
    <th>Photo</th>
    <th>Rating</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
 
  while ($data = $res->fetch_assoc()) {
      $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['moderator_name']; ?></td>
        <td><?php echo $data['moderator_email']; ?></td>
        <td><?php echo $data['moderator_qualification']; ?></td>
        <td><?php echo $data['brand_name']; ?></td>
        <td><img src="../Assets/Files/Moderator/Photo/<?php echo $data['moderator_photo']; ?>" width="100"></td>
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
        <p align="center" style="color:#F96; font-size:20px; margin: 0;">
          <?php
            $full_stars = floor($average_rating);
            $decimal_part = $average_rating - $full_stars;
            for ($s = 1; $s <= 5; $s++) {
                if ($s <= $full_stars) { echo '<i class="fas fa-star" style="color:#FC3"></i>'; }
                else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { echo '<i class="fas fa-star-half-alt" style="color:#FC3"></i>'; }
                else { echo '<i class="far fa-star" style="color:#999"></i>'; }
            }
          ?>
        </p>
        <div style="text-align:center; font-size:12px; color:#555;">
            <?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?>
        </div>
        </td>
        <td>
          <a href="Request.php?rid=<?php echo $data['moderator_id']; ?>" 
             onclick="return confirm('Are you sure you want to Book this moderator?');">Book</a>
        </td>
      </tr>
      <?php
  }
  ?>
</table>
<?php
  }
  else
  {
    ?>
     <span style="color:red">No Data Found</span> 
    <?php
  }
  ?>