<?php
include '../config/database.php';

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Gunakan prepared statement untuk keamanan
    $query = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ?");
    if ($query) {
        mysqli_bind_param($query, 'i', $id);
        if (mysqli_execute($query)) {
            mysqli_stmt_close($query);
            header("Location: index.php?deleted=1");
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
        mysqli_stmt_close($query);
    } else {
        echo "Database error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit;
}
?>