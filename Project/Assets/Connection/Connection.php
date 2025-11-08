<?php
$Server="localhost";
$User= "root";
$Password="";
$DB="db_thinkmate";
$Con=mysqli_connect($Server,$User,$Password,$DB);
if(!$Con)
{
	echo "Connection failed";
	}
?>