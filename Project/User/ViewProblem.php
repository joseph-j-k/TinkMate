<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/connection.php");
session_start();

if (!isset($_GET['pid'])) {
    echo "Invalid Request";
    exit;
}

$productId = $_GET['pid'];

// fetch product name
$selProduct = "SELECT product_name FROM tbl_product WHERE product_id = '$productId'";
$resProduct = $Con->query($selProduct);
if($resProduct->num_rows == 0) {
    echo "Product not found";
    exit;
}
$product = $resProduct->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Problems & Solutions - <?php echo $product['product_name']; ?></title>

<!-- 🌈 Modern Blue-White Styling -->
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
        font-size: 26px;
        font-weight: 600;
        margin-bottom: 30px;
    }

    .table-container {
        background: #fff;
        max-width: 1100px;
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
    }

    th {
        background-color: #2196f3;
        color: white;
        padding: 12px;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #e0e0e0;
        font-size: 15px;
        color: #333;
        vertical-align: top;
    }

    tr:nth-child(even) {
        background-color: #f5f9ff;
    }

    tr:hover {
        background-color: #e3f2fd;
        transition: 0.3s;
    }

    .a {
        text-decoration: none;
        background: #2196f3;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 500;
        transition: 0.3s;
        display: inline-block;
    }

    .a:hover {
        background: #42a5f5;
        transform: translateY(-2px);
    }

    .no-file {
        color: #999;
        font-style: italic;
    }

    /* Description and solution styling */
    td:nth-child(3), td:nth-child(4) {
        text-align: justify;
        padding: 10px 15px;
        line-height: 1.6;
    }

    /* Responsive */
    @media (max-width: 900px) {
        th, td {
            font-size: 13px;
            padding: 8px;
        }
    }

    @media (max-width: 600px) {
        h2 {
            font-size: 20px;
        }

        .table-container {
            width: 95%;
        }

        th, td {
            display: block;
            text-align: left;
        }

        th {
            background: #1565c0;
            font-size: 12px;
        }

        td {
            border-bottom: 1px solid #ddd;
            padding-left: 10px;
        }

        tr {
            margin-bottom: 10px;
            display: block;
        }
    }
</style>
</head>

<body>
<h2>🧩 Problems & Solutions for <span style="color:#0d47a1;"><?php echo $product['product_name']; ?></span></h2>

<div class="table-container">
<table>
    <tr>
        <th>Sl. No</th>
        <th>Problem Title</th>
        <th>Description</th>
        <th>Solutions</th>
        <th>Attachment</th>
    </tr>
    <?php
    $i = 0;
    $selProblem = "SELECT * FROM tbl_problem WHERE product_id = '$productId'";
    $resProblem = $Con->query($selProblem);

    if($resProblem->num_rows > 0) {
        while($row = $resProblem->fetch_assoc()) {
            $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><strong><?php echo $row['problem_title']; ?></strong></td>
                <td><?php echo nl2br($row['problem_description']); ?></td>
                <td><?php echo nl2br($row['problem_solution']); ?></td>
                <td>
                    <?php if(!empty($row['problem_file'])) { ?>
                        <a href="../Assets/Files/Problem/<?php echo $row['problem_file']; ?>" target="_blank" class="a">View File</a>
                    <?php } else { ?>
                        <span class="no-file">No File</span>
                    <?php } ?>
                </td>
            </tr>
            <?php
        }
    } else {
        ?>
        <tr>
            <td colspan="5" align="center" style="color:#666; font-style:italic;">No problems found for this product.</td>
        </tr>
        <?php
    }
    ?>
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>