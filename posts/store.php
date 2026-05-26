<?php
include '../config/database.php';

// Validasi input
if (!isset($_POST['title']) || !isset($_POST['category_id']) || !isset($_POST['content'])) {
    header("Location:index.php?error=missing_fields");
    exit();
}

$title = trim($_POST['title']);
$category_id = trim($_POST['category_id']);
$content = trim($_POST['content']);

// Validasi data tidak kosong
if (empty($title) || empty($category_id) || empty($content)) {
    header("Location:create.php?error=empty_fields");
    exit();
}

// Gunakan prepared statement untuk keamanan
$query = mysqli_prepare($conn, "INSERT INTO posts(title, category_id, content) VALUES(?, ?, ?)");

if (!$query) {
    header("Location:create.php?error=database_error");
    exit();
}

// Bind parameters - 'sis' = string, integer, string
mysqli_bind_param($query, 'sis', $title, $category_id, $content);

// Execute query
if (mysqli_execute($query)) {
    mysqli_stmt_close($query);
    header("Location:index.php?success=post_created");
    exit();
} else {
    header("Location:create.php?error=insert_failed");
    exit();
}

mysqli_stmt_close($query);
?>