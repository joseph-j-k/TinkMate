<?Php
$result='';
if(isset($_POST['btn_add']))
{
	$num1=$_POST['txt_num1'];
	$num2=$_POST['txt_num2'];
	$result=$num1+$num2;
	}
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td width="150">num1</td>
      <td width="34"><label for="txt_num1"></label>
      <input type="text" name="txt_num1" id="txt_num1" /></td>
    </tr>
    <tr>
      <td>num2</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num2" id="txt_num2" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_add" id="add" value="Submit" /></td>
    </tr>
    <tr>
      <td>result</td>
      <td>&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>