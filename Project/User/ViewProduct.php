<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/connection.php");
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>View Products</title>
<script src="../Assets/JQ/JQuery.js"></script>

<!-- 🌈 Modern Styling -->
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
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .container {
        display: flex;
        gap: 25px;
        padding: 30px;
    }

    /* Left Filter Panel */
    .filter-section {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 280px;
        padding: 25px;
        height: fit-content;
    }

    .filter-section h3 {
        margin-bottom: 15px;
        color: #1565c0;
        border-bottom: 2px solid #bbdefb;
        padding-bottom: 5px;
    }

    .filter-section input[type="text"] {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .filter-section input[type="text"]:focus {
        border-color: #2196f3;
        box-shadow: 0 0 5px rgba(33,150,243,0.3);
        outline: none;
    }

    .filter-section label {
        display: block;
        margin-bottom: 8px;
        cursor: pointer;
        color: #444;
        font-size: 14px;
    }

    .filter-section input[type="checkbox"] {
        margin-right: 8px;
        accent-color: #2196f3;
    }

    /* Right Product Display */
    .product-section {
        flex: 1;
    }

    .product-section h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 30px;
    }

    .product-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        justify-items: center;
    }

    .product-card {
        background: #fff;
        border-radius: 15px;
        width: 100%;
        max-width: 300px;
        padding: 15px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .product-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 10px;
    }

    .product-card h4 {
        margin: 10px 0 5px 0;
        color: #1565c0;
        font-weight: 600;
    }

    .product-card p {
        font-size: 14px;
        color: #555;
        margin: 5px 0;
    }

    .product-card span {
        display: inline-block;
        background: #2196f3;
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 13px;
        margin-top: 8px;
        transition: 0.3s;
    }

    .product-card span:hover {
        background: #42a5f5;
    }

    /* Responsive */
    @media (max-width: 1100px) {
        .product-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 700px) {
        .container {
            flex-direction: column;
            align-items: center;
        }
        .filter-section {
            width: 90%;
        }
        .product-container {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>

<body>
<div class="container">
    <!-- Left Filter Section -->
    <div class="filter-section">
        <h3>🔍 Search</h3>
        <input type="text" id="txt_name" placeholder="Search product name..." onkeyup="loadProducts()">

        <h3>📂 Category</h3>
        <?php
        $catQry = "SELECT * FROM tbl_category";
        $catRes = $Con->query($catQry);
        while ($cat = $catRes->fetch_assoc()) {
            echo '<label><input type="checkbox" class="category-filter" value="'.$cat['category_id'].'" onchange="loadSubcategories(); loadProducts();"> '.$cat['category_name'].'</label>';
        }
        ?>

        <h3>🧩 Subcategory</h3>
        <div id="subcategoryContainer">
            <p style="color:#777; font-size:13px;">Select a category first</p>
        </div>
    </div>

    <!-- Right Product Section -->
    <div class="product-section">
        <h2>🛍️ Products</h2>
        <div id="productContainer" class="product-container">
            <!-- Products will be loaded here via AJAX -->
        </div>
    </div>
</div>

<script>
function loadSubcategories() {
    var selectedCategories = [];
    $(".category-filter:checked").each(function() {
        selectedCategories.push($(this).val());
    });

    $.ajax({
        url: "../Assets/AjaxPages/AjaxFilterSubcategory.php",
        type: "POST",
        data: { categories: selectedCategories },
        success: function(response) {
            $("#subcategoryContainer").html(response);
        }
    });
}

function loadProducts() {
    var keyword = $("#txt_name").val();
    var selectedCategories = [];
    var selectedSubcategories = [];

    $(".category-filter:checked").each(function() {
        selectedCategories.push($(this).val());
    });

    $(".subcategory-filter:checked").each(function() {
        selectedSubcategories.push($(this).val());
    });

    $.ajax({
        url: "../Assets/AjaxPages/AjaxFilterProduct.php",
        type: "POST",
        data: {
            keyword: keyword,
            categories: selectedCategories,
            subcategories: selectedSubcategories
        },
        success: function(response) {
            $("#productContainer").html(response);
        }
    });
}

// initial load
loadProducts();
</script>
</body>
</html>
<?php include("Foot.php"); ?>
