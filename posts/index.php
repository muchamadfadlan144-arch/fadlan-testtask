<?php
include '../config/database.php';
include '../layout/header.php';

$query = mysqli_query($conn, "
    SELECT posts.*, categories.name AS category_name
    FROM posts
    LEFT JOIN categories
    ON posts.category_id = categories.id
");
?>

<div class="d-flex justify-content-between mb-3">
    <h2>Data Artikel</h2>

    <a href="create.php" class="btn btn-primary">
        Tambah Artikel
    </a>
</div>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; while($post=mysqli_fetch_assoc($query)) : ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= $post['title']; ?></td>
        <td><?= $post['category_name']; ?></td>

        <td>
            <a href="edit.php?id=<?= $post['id']; ?>" class="btn btn-warning btn-sm">
                Edit
            </a>

            <a href="delete.php?id=<?= $post['id']; ?>" class="btn btn-danger btn-sm">
                Hapus
            </a>
        </td>
    </tr>

    <?php endwhile; ?>
</table>

<?php include '../layout/footer.php'; ?>