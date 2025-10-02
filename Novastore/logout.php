<?php
require 'inc/db.php';
session_destroy();
header('Location: login.php');
exit;
?>
