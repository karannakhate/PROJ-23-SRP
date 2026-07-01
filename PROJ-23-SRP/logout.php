<?php
session_start();
session_unset();
session_destroy();

echo "<script>alert('Logout Sucessfully')</script>";
header('refresh:0; url=signin.php');
?>