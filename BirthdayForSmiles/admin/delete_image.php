<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: /BirthdayForSmiles/admin/login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Get image filename
    $stmt = $conn->prepare("SELECT image FROM gallery WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($image);
    $stmt->fetch();
    $stmt->close();

    // Delete file from folder
    if(file_exists('../gallery/'.$image)){
        unlink('../gallery/'.$image);
    }

    // Delete from DB
    $stmt = $conn->prepare("DELETE FROM gallery WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: /BirthdayForSmiles/admin/gallery.php");
exit();
?>
