<?php
if(isset($_POST['btn_submit']))
{
	$number1 = $_POST['txt_num1'];
     $number2 = $_POST['txt_num2'];
	if($number1>$number2)
{
echo $largest = $number1;
echo $smalllest = $number2;
}
else
{
echo $largest = $number2;
echo $smallest = $number1;
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">

  <table width="200" border="1">
    <tr>
      <td>number1</td>
      <td><label for="txt_num1"></label>
      <input type="text" name="txt_num4" id="txt_num1" /></td>
    </tr>
    <tr>
      <td>number2</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num3" id="txt_num2" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="bts_submit" value="check" /></td>
    </tr>
    <tr>
      <td>largest</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>smallest</td>
      <td>&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>