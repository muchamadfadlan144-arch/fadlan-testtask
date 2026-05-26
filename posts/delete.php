<?php
include '../config/database.php';

if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

// Gunakan prepared statement untuk keamanan
$query = mysqli_prepare($conn, "DELETE FROM posts WHERE id = ?");
if ($query) {
    mysqli_bind_param($query, 'i', $id);
    if (mysqli_execute($query)) {
        mysqli_stmt_close($query);
        header("Location:index.php?success=post_deleted");
        exit();
    } else {
        header("Location:index.php?error=delete_failed");
        exit();
    }
    mysqli_stmt_close($query);
} else {
    header("Location:index.php?error=database_error");
    exit();
}
?>