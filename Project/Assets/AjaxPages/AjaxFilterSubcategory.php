<?php
include("../Connection/connection.php");

if (!empty($_POST['categories'])) {
    $categories = implode(",", $_POST['categories']);
    $sel = "SELECT * FROM tbl_subcategory WHERE category_id IN ($categories)";
    $res = $Con->query($sel);

    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            echo '<label><input type="checkbox" class="subcategory-filter" value="'.$row['subcategory_id'].'" onchange="loadProducts()"> '.$row['subcategory_name'].'</label>';
        }
    } else {
        echo "<p style='color:#777;font-size:13px;'>No subcategories found</p>";
    }
} else {
    echo "<p style='color:#777;font-size:13px;'>Select a category first</p>";
}
?>
