<?php
include '../config/database.php';
include '../layout/header.php';

if(isset($_POST['submit'])){

    // Validasi input
    if (!isset($_POST['name']) || empty(trim($_POST['name']))) {
        $error = "Nama kategori tidak boleh kosong";
    } else {
        $name = trim($_POST['name']);

        // Cek apakah kategori sudah ada
        $check = mysqli_query($conn, "SELECT * FROM categories WHERE name = '$name'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Kategori sudah ada";
        } else {
            // Gunakan prepared statement untuk keamanan
            $query = mysqli_prepare($conn, "INSERT INTO categories(name) VALUES(?)");

            if ($query) {
                mysqli_bind_param($query, 's', $name);
                if (mysqli_execute($query)) {
                    mysqli_stmt_close($query);
                    header("Location: index.php?success=1");
                    exit;
                } else {
                    $error = "Gagal menambahkan kategori: " . mysqli_error($conn);
                }
                mysqli_stmt_close($query);
            } else {
                $error = "Database error: " . mysqli_error($conn);
            }
        }
    }
}

if(isset($_GET['success'])) {
    $success = "Kategori berhasil ditambahkan";
}

if(isset($_GET['deleted'])) {
    $success = "Kategori berhasil dihapus";
}

$categories = mysqli_query($conn, "
    SELECT * FROM categories
");
?>

<h2>Kategori</h2>

<?php if(isset($error)) : ?>
    <div class="alert alert-danger" role="alert">
        <?= $error; ?>
    </div>
<?php endif; ?>

<?php if(isset($success)) : ?>
    <div class="alert alert-success" role="alert">
        <?= $success; ?>
    </div>
<?php endif; ?>

<form method="POST" class="mb-3">

    <div class="row">
        <div class="col-md-10">
            <input type="text" name="name" class="form-control" placeholder="Masukkan nama kategori..." required>
        </div>

        <div class="col-md-2">
            <button type="submit" name="submit" class="btn btn-primary w-100">
                Tambah
            </button>
        </div>
    </div>

</form>

<table class="table table-bordered">

<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($category=mysqli_fetch_assoc($categories)) : ?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $category['name']; ?></td>

    <td>
        <a href="delete.php?id=<?= $category['id']; ?>" class="btn btn-danger btn-sm">
            Hapus
        </a>
    </td>
</tr>

<?php endwhile; ?>

</table>

<?php include '../layout/footer.php'; ?>