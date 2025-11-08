<?php
include("../Assets/Connection/Connection.php");
?>
<?php include("Head.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Brand Gallery</title>

  <style>
    * {
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      margin: 0;
      padding: 30px;
      background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    h2 {
      text-align: center;
      color: #2d3436;
      margin-bottom: 40px;
      font-weight: 600;
      letter-spacing: 1px;
    }

    /* 🌟 3 cards per row */
    .brand-container {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      justify-items: center;
      align-items: start;
      padding: 10px;
    }

    /* Card styling */
    .brand-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      width: 100%;
      max-width: 300px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      text-decoration: none; /* remove link underline */
      color: inherit; /* inherit text color */
    }

    .brand-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .brand-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-bottom: 2px solid #f1f1f1;
    }

    .brand-card h4 {
      padding: 15px 0;
      font-size: 16px;
      color: #2196f3;
      margin: 0;
      font-weight: 600;
    }

    .no-data {
      text-align: center;
      color: #555;
      font-size: 16px;
      margin-top: 30px;
    }

    /* 📱 Responsive for smaller devices */
    @media (max-width: 1000px) {
      .brand-container {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 650px) {
      .brand-container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <h2>✨ Our Brands</h2>
  
  <div class="brand-container">
    <?php
    $sel = "SELECT * FROM tbl_brand";
    $res = $Con->query($sel);

    if ($res && $res->num_rows > 0) {
      while ($data = $res->fetch_assoc()) {
        $photo = $data['brand_photo'] ? "../Assets/Files/Brand/" . $data['brand_photo'] : "https://via.placeholder.com/200x180?text=No+Image";
        $brandId = $data['brand_id'];
        ?>
        <a href="ViewProduct.php?bid=<?php echo $brandId; ?>" class="brand-card">
          <img src="<?php echo $photo; ?>" alt="<?php echo htmlspecialchars($data['brand_name']); ?>">
          <h4><?php echo htmlspecialchars($data['brand_name']); ?></h4>
        </a>
        <?php
      }
    } else {
      echo "<div class='no-data'>No brands found.</div>";
    }
    ?>
  </div>
</body>
</html>
<?php include("Foot.php"); ?>