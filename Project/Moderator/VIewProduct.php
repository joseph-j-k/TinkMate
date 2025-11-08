<?php include("Head.php"); ?>
<?php
session_start();
include("../Assets/Connection/connection.php");

// Get logged-in moderator's brand
$moderator_id = $_SESSION['mid'];
$selBrand = "SELECT brand_id FROM tbl_moderator WHERE moderator_id='" . $moderator_id . "'";
$resBrand = $Con->query($selBrand);
$brandData = $resBrand->fetch_assoc();
$brand_id = $brandData['brand_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>My Brand Products</title>

<!-- 🌈 Elegant Blue-White Styling -->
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
        color: #1565c0;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .table-container {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        max-width: 90%;
        margin: auto;
        padding: 20px 25px;
        transition: 0.3s;
    }

    .table-container:hover {
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        padding: 12px 10px;
        text-align: center;
        font-size: 15px;
    }

    th {
        background-color: #1976d2;
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    tr:nth-child(even) {
        background-color: #f4f8fb;
    }

    tr:hover {
        background-color: #e3f2fd;
        transition: 0.2s;
    }

    td {
        color: #333;
    }

    .a {
        text-decoration: none;
        background: #2196f3;
        color: #fff;
        padding: 7px 14px;
        border-radius: 6px;
        font-size: 14px;
        transition: 0.3s;
    }

    .a:hover {
        background: #42a5f5;
        transform: scale(1.05);
    }

    .no-data {
        text-align: center;
        font-style: italic;
        color: #999;
        padding: 15px;
    }

    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }

        thead {
            display: none;
        }

        tr {
            background: #f9f9f9;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 10px;
        }

        td {
            text-align: left;
            padding: 10px 5px;
            border: none;
            position: relative;
        }

        td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #1976d2;
            display: block;
        }
    }
</style>
</head>

<body>
    <h2>📦 My Brand Products</h2>
    <div class="table-container">
        <form id="form1" name="form1" method="post" action="">
            <table>
                <thead>
                    <tr>
                        <th>SL No</th>
                        <th>Product Name</th>
                        <th>Details</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Subcategory</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    $sel = "SELECT *
                            FROM tbl_product p
                            INNER JOIN tbl_brand b ON p.brand_id = b.brand_id
                            INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
                            INNER JOIN tbl_category c ON s.category_id = c.category_id
                            WHERE p.brand_id='" . $brand_id . "'";
                    $qq = $Con->query($sel);

                    while ($data = $qq->fetch_assoc()) {
                        $i++;
                    ?>
                    <tr>
                        <td data-label="SL No"><?php echo $i; ?></td>
                        <td data-label="Product Name"><?php echo $data['product_name']; ?></td>
                        <td data-label="Details"><?php echo $data['product_details']; ?></td>
                        <td data-label="Brand"><?php echo $data['brand_name']; ?></td>
                        <td data-label="Category"><?php echo $data['category_name']; ?></td>
                        <td data-label="Subcategory"><?php echo $data['subcategory_name']; ?></td>
                        <td data-label="Action">
                            <a href="AddProblem.php?pid=<?php echo $data['product_id']; ?>" class="a">AddProblem</a>
                        </td>
                    </tr>
                    <?php
                    }

                    if ($i == 0) {
                        echo "<tr><td colspan='7' class='no-data'>No products found for your brand.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </form>
    </div>
</body>
</html>
<?php include("Foot.php"); ?>
