<?php
include("../Connection/connection.php");

$keyword = $_POST['keyword'] ?? '';
$categories = $_POST['categories'] ?? [];
$subcategories = $_POST['subcategories'] ?? [];

$where = "1=1";

if ($keyword != '') {
    $where .= " AND product_name LIKE '%$keyword%'";
}

if (!empty($categories)) {
    $catList = implode(",", $categories);
    $where .= " AND subcategory_id IN (SELECT subcategory_id FROM tbl_subcategory WHERE category_id IN ($catList))";
}

if (!empty($subcategories)) {
    $subList = implode(",", $subcategories);
    $where .= " AND subcategory_id IN ($subList)";
}

$sel = "SELECT * FROM tbl_product WHERE $where";
$res = $Con->query($sel);

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo '
        <div class="product-card">
            <img src="../Assets/Files/Product/'.($row['product_photo'] ?? 'default.png').'" alt="Product">
            <h4>'.htmlspecialchars($row['product_name']).'</h4>
            <p>'.htmlspecialchars($row['product_details']).'</p>
            <a href="ViewProblem.php?pid=' . $row['product_id'] . '">View Problem</a>
        </div>';
    }
} else {
    echo "<p style='grid-column: span 3; text-align:center; color:#777;'>No products found</p>";
}
?>
