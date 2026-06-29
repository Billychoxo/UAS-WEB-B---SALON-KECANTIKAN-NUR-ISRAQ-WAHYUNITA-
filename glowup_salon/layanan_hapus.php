<?php
include 'config/database.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "DELETE FROM layanan WHERE id = '$id'";

if (mysqli_query($conn, $query)) {
    header("Location: dashboard.php");
    exit;
}
?>