<?php
include '../config/database.php';
include '../layout/header.php';

if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

$query = mysqli_prepare($conn, "SELECT * FROM posts WHERE id = ?");
mysqli_bind_param($query, 'i', $id);
mysqli_execute($query);
$post = mysqli_fetch_assoc(mysqli_get_result($query));
mysqli_stmt_close($query);

if(!$post) {
    header("Location: index.php?error=post_not_found");
    exit();
}

$data = $post;

$categories = mysqli_query($conn, "
    SELECT * FROM categories
");
?>

<h2>Edit Artikel</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?= $data['id']; ?>">

    <div class="mb-3">
        <label>Judul</label>

        <input
            type="text"
            name="title"
            class="form-control"
            value="<?= $data['title']; ?>"
        >
    </div>

    <div class="mb-3">
        <label>Kategori</label>

        <select name="category_id" class="form-control">

            <?php while($category=mysqli_fetch_assoc($categories)) : ?>

            <option
                value="<?= $category['id']; ?>"

                <?php
                if($category['id'] == $data['category_id']){
                    echo "selected";
                }
                ?>
            >
                <?= $category['name']; ?>
            </option>

            <?php endwhile; ?>

        </select>
    </div>

    <div class="mb-3">
        <label>Konten</label>

        <textarea
            name="content"
            class="form-control"
            rows="5"
        ><?= $data['content']; ?></textarea>
    </div>

    <button class="btn btn-success">
        Update
    </button>

</form>

<?php include '../layout/footer.php'; ?>