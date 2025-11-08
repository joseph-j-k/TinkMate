<?php
include("../Connection/connection.php");

$name = $_GET['name'] ?? '';
$brand = $_GET['brand'] ?? '';
$category = $_GET['category'] ?? '';
$subcategory = $_GET['subcategory'] ?? '';

$sel = "SELECT * FROM tbl_product p 
        INNER JOIN tbl_brand b ON p.brand_id = b.brand_id
        INNER JOIN tbl_subcategory sc ON sc.subcategory_id = p.subcategory_id
        INNER JOIN tbl_category c ON sc.category_id = c.category_id
        WHERE 1=1";

if($name != "") {
    $sel .= " AND p.product_name LIKE '%".$name."%'";
}
if($brand != "") {
    $sel .= " AND p.brand_id = '".$brand."'";
}
if($category != "") {
    $sel .= " AND c.category_id = '".$category."'";
}
if($subcategory != "") {
    $sel .= " AND sc.subcategory_id = '".$subcategory."'";
}
if($name != "" && $brand != "" )
{

    $sel .= " AND p.product_name LIKE '%".$name."%'  AND p.brand_id = '".$brand."'  ";
}
if( $brand != "" && $category != "")
{

    $sel .= "   AND p.brand_id = '".$brand."' AND c.category_id = '".$category."' ";
}

if( $brand != "" && $category != "" && $subcategory != "") 
{

    $sel .= "  AND p.brand_id = '".$brand."' AND sc.subcategory_id = '".$subcategory."'";
}

if($name != "" && $brand != "" && $category != "")
{

    $sel .= " AND p.product_name LIKE '%".$name."%'  AND p.brand_id = '".$brand."' AND c.category_id = '".$category."' ";
}

if($name != "" && $brand != "" && $category != "" && $subcategory != "") 
{

    $sel .= " AND p.product_name LIKE '%".$name."%'  AND p.brand_id = '".$brand."' AND sc.subcategory_id = '".$subcategory."'";
}
$res = $Con->query($sel);
?>

<table border="1" cellpadding="8">
  <tr>
    <th>Sl.no</th>
    <th>Name</th>
    <th>Details</th>
    <th>Brand</th>
    <th>Category</th>
    <th>SubCategory</th>
    <th>Action</th>
  </tr>
  <?php 
  $i=0;
  if($res->num_rows > 0) {
      while($data=$res->fetch_assoc()) {
          $i++; ?>
          <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $data['product_name']; ?></td>
            <td><?php echo $data['product_details']; ?></td>
            <td><?php echo $data['brand_name']; ?></td>
            <td><?php echo $data['category_name']; ?></td>
            <td><?php echo $data['subcategory_name']; ?></td>
            <td><a href="ViewProblem.php?pid=<?php echo $data['product_id']?>">View Problems</a></td>
          </tr>
  <?php } 
  } else { ?>
      <tr>
        <td colspan="7" align="center">No Products Found</td>
      </tr>
  <?php } ?>
</table>
