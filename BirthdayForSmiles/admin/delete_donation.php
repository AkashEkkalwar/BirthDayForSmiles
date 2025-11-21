<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: /BirthdayForSmiles/admin/login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM donations WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: /BirthdayForSmiles/admin/dashboard.php");
exit();
?>
