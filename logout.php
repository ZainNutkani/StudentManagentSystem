<?php
session_start();

$_SESSION = [];

session_destroy();

header("Location: utils/login/login.php");
exit();
?>
