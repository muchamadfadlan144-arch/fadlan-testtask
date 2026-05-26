<?php
include '../config/database.php';
include '../layout/header.php';

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<h2>Tambah Artikel</h2>

<form action="store.php" method="POST">

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Kategori</label>

        <select name="category_id" class="form-control">

            <?php while($category=mysqli_fetch_assoc($categories)) : ?>

            <option value="<?= $category['id']; ?>">
                <?= $category['name']; ?>
            </option>

            <?php endwhile; ?>

        </select>
    </div>

    <div class="mb-3">
        <label>Konten</label>

        <textarea name="content" class="form-control" rows="5"></textarea>
    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

<?php include '../layout/footer.php'; ?>