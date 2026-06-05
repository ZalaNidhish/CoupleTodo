<?php

session_start();
$_SESSION = [];
session_destroy();

header('Location: /ems-system/index.php');
exit();

?>