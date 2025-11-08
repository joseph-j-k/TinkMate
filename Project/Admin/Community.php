<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
$communityId = "";
$communityName = "";
$brandId = "";
$description = "";
$logo = "";

// Insert / Update
if (isset($_POST['btn_submit'])) {
    $communityName = $_POST['txt_name'];
    $brandId = $_POST['sel_brand'];
    $description = $_POST['txt_description'];
    $hiddenId = $_POST['txt_hidden'];

    $logo = $_FILES['file_logo']['name'];
    $tempLogo = $_FILES['file_logo']['tmp_name'];
    if ($logo != "") {
        move_uploaded_file($tempLogo, "../Assets/Files/Community/" . $logo);
    }

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_community 
                   SET community_name='" . $communityName . "', 
                       brand_id='" . $brandId . "', 
                       community_description='" . $description . "'";
        if ($logo != "") {
            $updQry .= ", community_logo='" . $logo . "'";
        }
        $updQry .= " WHERE community_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
            echo "<script>alert('Community Updated Successfully');window.location='Community.php';</script>";
        }
    } else {
        $insQry = "INSERT INTO tbl_community(community_name, brand_id, community_description, community_logo) 
                   VALUES ('" . $communityName . "','" . $brandId . "','" . $description . "','" . $logo . "')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Community Created Successfully');window.location='Community.php';</script>";
        }
    }
}

// Delete
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_community WHERE community_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Community Deleted');window.location='Community.php';</script>";
    }
}

// Edit
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_community WHERE community_id='" . $_GET['eid'] . "'";
    $res = $Con->query($selQry);
    $data = $res->fetch_assoc();
    $communityId = $data['community_id'];
    $communityName = $data['community_name'];
    $brandId = $data['brand_id'];
    $description = $data['community_description'];
    $logo = $data['community_logo'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Community Management</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{background:linear-gradient(135deg,#dfe9f3,#ffffff);color:#2d3436;}
h3{text-align:center;color:#2d3436;margin-bottom:25px;font-weight:600;}
.form-card,.table-card{background:#fff;border-radius:15px;box-shadow:0 8px 20px rgba(0,0,0,0.1);padding:25px 30px;width:100%;max-width:800px;margin:auto;margin-bottom:40px;transition:0.3s;}
.form-card:hover,.table-card:hover{box-shadow:0 10px 30px rgba(0,0,0,0.15);}
table{width:100%;border-collapse:collapse;}
td,th{padding:10px 8px;text-align:left;}
th{background:#2196f3;color:#fff;font-weight:600;text-align:center;}
tr:nth-child(even){background:#f2f8ff;}
tr:hover{background:#e3f2fd;transition:0.2s;}
input[type=text],textarea,select{width:100%;padding:10px;border:1px solid #ccc;border-radius:8px;transition:0.3s;font-size:14px;}
input[type=text]:focus,textarea:focus,select:focus{border-color:#2196f3;box-shadow:0 0 5px rgba(33,150,243,0.3);outline:none;}
input[type=file]{font-size:14px;}
input[type=submit],input[type=reset]{background:#2196f3;color:#fff;border:none;padding:10px 20px;border-radius:8px;cursor:pointer;transition:0.3s;font-size:15px;margin:5px;}
input[type=reset]{background:#636e72;}
input[type=submit]:hover{background:#42a5f5;}
input[type=reset]:hover{background:#b2bec3;}
a{text-decoration:none;color:#0984e3;font-weight:500;transition:0.3s;}
a:hover{color:#0652dd;text-decoration:underline;}
@media(max-width:768px){
.form-card,.table-card{width:95%;padding:20px;}
td,th{font-size:13px;}
input[type=text],input[type=submit],input[type=reset]{font-size:13px;}
}
</style>
</head>
<body>

<h3>Community Registration</h3>
<div class="form-card">
<form method="post" enctype="multipart/form-data">
  <table>
    <tr>
      <td><label>Community Name</label></td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $communityId; ?>" />
        <input type="text" name="txt_name" placeholder="Enter community name" value="<?php echo $communityName; ?>" required />
      </td>
    </tr>
    <tr>
      <td><label>Brand</label></td>
      <td>
        <select name="sel_brand" required>
          <option value="">-- Select Brand --</option>
          <?php
          $selBrand = "SELECT * FROM tbl_brand";
          $resBrand = $Con->query($selBrand);
          while ($brand = $resBrand->fetch_assoc()) {
            $selected = ($brandId == $brand['brand_id']) ? "selected" : "";
            echo "<option value='{$brand['brand_id']}' $selected>{$brand['brand_name']}</option>";
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td><label>Description</label></td>
      <td><textarea name="txt_description" rows="4" placeholder="Enter community description" required><?php echo $description; ?></textarea></td>
    </tr>
    <tr>
      <td><label>Logo</label></td>
      <td>
        <input type="file" name="file_logo" accept="image/*" />
        <?php if ($logo != "") { ?><br><br><img src="../Assets/Files/Community/<?php echo $logo; ?>" width="100" style="border-radius:10px;"><?php } ?>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" value="Save" />
        <input type="reset" value="Cancel" />
      </td>
    </tr>
  </table>
</form>
</div>

<h3>Existing Communities</h3>
<div class="table-card">
<table>
  <tr>
    <th>SI No</th>
    <th>Community Name</th>
    <th>Brand</th>
    <th>Description</th>
    <th>Logo</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $sel = "SELECT * FROM tbl_community c INNER JOIN tbl_brand b ON c.brand_id=b.brand_id";
  $res = $Con->query($sel);
  while ($data = $res->fetch_assoc()) {
    $i++;
  ?>
  <tr>
    <td align="center"><?php echo $i; ?></td>
    <td><?php echo $data['community_name']; ?></td>
    <td><?php echo $data['brand_name']; ?></td>
    <td><?php echo $data['community_description']; ?></td>
    <td align="center">
      <?php if ($data['community_logo'] != "") { ?>
        <img src="../Assets/Files/Community/<?php echo $data['community_logo']; ?>" width="80" style="border-radius:10px;">
      <?php } else { echo "No Logo"; } ?>
    </td>
    <td align="center">
      <a href="Community.php?eid=<?php echo $data['community_id']; ?>">✏️ Edit</a> |
      <a href="Community.php?did=<?php echo $data['community_id']; ?>" onclick="return confirm('Delete this community?');">🗑️ Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>