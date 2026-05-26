<?php
include 'config/database.php';
include 'layout/header.php';

if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

$query = mysqli_prepare($conn, "
    SELECT posts.*, categories.name AS category_name
    FROM posts
    LEFT JOIN categories
    ON posts.category_id = categories.id
    WHERE posts.id = ?
");

mysqli_bind_param($query, 'i', $id);
mysqli_execute($query);
$result = mysqli_get_result($query);
$post = mysqli_fetch_assoc($result);
mysqli_stmt_close($query);

if(!$post) {
    header("Location: index.php?error=post_not_found");
    exit();
}
?>

<h2><?= $post['title']; ?></h2>

<p class="text-muted">
    Kategori: <?= $post['category_name']; ?>
</p>

<p>
    <?= $post['content']; ?>
</p>

<div class="d-flex gap-2 mt-4">
    <a href="posts/edit.php?id=<?= $post['id']; ?>" class="btn btn-warning">
        ✏️ Edit
    </a>

    <a href="posts/delete.php?id=<?= $post['id']; ?>" class="btn btn-danger">
        🗑️ Hapus
    </a>

    <a href="index.php" class="btn btn-secondary">
        ← Kembali ke Index
    </a>
</div>

<?php include 'layout/footer.php'; ?>