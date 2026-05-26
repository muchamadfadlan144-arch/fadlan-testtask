<?php
include '../config/database.php';

// Validasi input
if (!isset($_POST['id']) || !isset($_POST['title']) || !isset($_POST['category_id']) || !isset($_POST['content'])) {
    header("Location:index.php?error=missing_fields");
    exit();
}

$id = (int)$_POST['id'];
$title = trim($_POST['title']);
$category_id = (int)$_POST['category_id'];
$content = trim($_POST['content']);

// Validasi data tidak kosong
if (empty($title) || empty($category_id) || empty($content)) {
    header("Location:edit.php?id=$id&error=empty_fields");
    exit();
}

// Gunakan prepared statement untuk keamanan
$query = mysqli_prepare($conn, "
    UPDATE posts
    SET
        title = ?,
        category_id = ?,
        content = ?
    WHERE id = ?
");

if ($query) {
    mysqli_bind_param($query, 'sisi', $title, $category_id, $content, $id);
    if (mysqli_execute($query)) {
        mysqli_stmt_close($query);
        header("Location:index.php?success=post_updated");
        exit();
    } else {
        header("Location:edit.php?id=$id&error=update_failed");
        exit();
    }
    mysqli_stmt_close($query);
} else {
    header("Location:edit.php?id=$id&error=database_error");
    exit();
}
?>