<?php
session_start();
session_unset();
session_unset();
header("location:Guest/Login.php");
?>