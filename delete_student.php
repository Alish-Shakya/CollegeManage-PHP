<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$id = $_GET['id'];
$sql = "DELETE FROM students WHERE id=$id";
$conn->query($sql);
header("Location: dashboard.php");
?>
