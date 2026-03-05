<?php
require __DIR__ . '/../includes/app.php';
unset($_SESSION['public_user']);
$returnTo = (string) ($_GET['r'] ?? '/redeemed-gospel-church/index.php');
header('Location: ' . $returnTo);
exit;
