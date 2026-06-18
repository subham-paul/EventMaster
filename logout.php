<?php
session_start();

session_unset();
session_destroy();

$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
$root_dir = "/eventMaster/";

header("Location: " . $base_url . $root_dir . "index.php");
exit();
?>