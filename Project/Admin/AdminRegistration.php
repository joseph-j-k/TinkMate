<?php
include("../Assets/Connection/Connection.php");

$adminId = "";
$adminName = "";
$adminEmail = "";
$adminPassword = "";

// DELETE
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_admin WHERE admin_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert('Record Deleted');
            window.location = 'AdminRegistration.php';
        </script>
<?php
        exit();
    }
}

// EDIT (FETCH DATA)
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_admin WHERE admin_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        $adminId = $data['admin_id'];
        $adminName = $data['admin_name'];
        $adminEmail = $data['admin_email'];
        $adminPassword = $data['admin_password'];
    }
}

// INSERT / UPDATE
if (isset($_POST['btn_submit'])) {
    $adminName = $_POST['txt_name'];
    $adminEmail = $_POST['email_email'];
    $adminPassword = $_POST['password_password'];
    $hiddenId = $_POST['txt_hidden'];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_admin 
                   SET admin_name='" . $adminName . "', 
                       admin_email='" . $adminEmail . "', 
                       admin_password='" . $adminPassword . "' 
                   WHERE admin_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert('Admin Updated Successfully');
                window.location = 'AdminRegistration.php';
            </script>
<?php
        }
    } else {
        $inQry = "INSERT INTO tbl_admin(admin_name, admin_email, admin_password) 
                  VALUES ('" . $adminName . "','" . $adminEmail . "','" . $adminPassword . "')";
        if ($Con->query($inQry)) {
?>
            <script>
                alert('Admin Inserted Successfully');
                window.location = 'AdminRegistration.php';
            </script>
<?php
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Registration</title>
</head>
<body>

<h3>Admin Registration</h3>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <td>Name</td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $adminId ?>" />
        <input type="text" name="txt_name" id="txt_name" value="<?php echo $adminName ?>" required />
      </td>
    </tr>
    <tr>
      <td>Email</td>
      <td>
        <input type="email" required name="email_email" id="email_email" value="<?php echo $adminEmail ?>" required />
      </td>
    </tr>
    <tr>
      <td>Password</td>
      <td>
        <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" name="password_password" id="password_password" value="<?php echo $adminPassword ?>" required />
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="reset" name="btn_reset" id="btn_reset" value="Reset" />
      </td>
    </tr>
  </table>
</form>

<h3>Registered Admins</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>SI.no</th>
    <th>Admin Name</th>
    <th>Email</th>
    <th>Action</th>
  </tr>
  <?php
  $selQry = "SELECT * FROM tbl_admin";
  $i = 0;
  $row = $Con->query($selQry);
  while ($data = $row->fetch_assoc()) {
      $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['admin_name'] ?></td>
    <td><?php echo $data['admin_email'] ?></td>
    <td>
      <a href="AdminRegistration.php?did=<?php echo $data['admin_id'] ?>" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a> |
      <a href="AdminRegistration.php?eid=<?php echo $data['admin_id'] ?>">Edit</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>

</body>
</html>
