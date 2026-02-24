<?php
session_start();

$_SESSION = array();
session_destroy();

setcookie("user_name", "", time() - 3600, "/");

header("Location: form.php");
exit();
?>