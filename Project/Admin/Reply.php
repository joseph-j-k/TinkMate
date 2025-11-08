<?php
session_start();
include("../Assets/Connection/connection.php");
if(isset($_POST['btn_submit']))
{
	$rep=$_POST['txt_replay'];
	$upqry="update tbl_complaint SET complaint_reply='".$rep."',complaint_status=1 where complaint_id ='".$_GET['cid']."'";
	if($in=$Con->query($upqry));
	{
		?>
        <script>
        alert ("the replay has been updated");
		window.location="ViewComplaint.php"
        </script>
        <?php
		}
	
	
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Replay</td>
      <td><label for="txt_replay"></label>
      <textarea name="txt_replay" id="txt_replay" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="6"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>