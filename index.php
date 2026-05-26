<?php
include 'config/database.php';
include 'layout/header.php';
?>

<!-- HERO SECTION -->
<div class="p-5 mb-4 bg-secondary rounded-3 shadow-sm text-light">
    <div class="container-fluid py-4">

        <h1 class="display-5 fw-bold">
            Selamat Datang di Blogspots
        </h1>

        <p class="col-md-8 fs-5">
            Website sederhana berbasis PHP & MySQL.
            Di sini kamu bisa membaca artikel tentang teknologi,
            game, animasi, tutorial, dan banyak hal menarik lainnya.
        </p>

        <a href="posts/index.php" class="btn btn-primary btn-lg">
            Kelola Artikel
        </a>

    </div>
</div>

<!-- INFO CARD -->
<div class="row mb-4">

    <div class="col-md-4">
        <div class="card shadow-sm text-bg-dark">
            <div class="card-body">

                <h4>💻 Teknologi</h4>

                <p>
                    Artikel seputar coding, website,
                    komputer, dan tutorial pemrograman.
                </p>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm text-bg-dark">
            <div class="card-body">

                <h4>🎮 Game</h4>

                <p>
                    Berita game, tips bermain,
                    dan rekomendasi game seru.
                </p>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm text-bg-dark">
            <div class="card-body">

                <h4>🎌 Animasi</h4>

                <p>
                    Review animasi, karya animasi pencil, 
                    dan macam-macam animasi menarik lainnya.
                </p>

            </div>
        </div>
    </div>

</div>

<?php

$query = mysqli_query($conn, "
    SELECT posts.*, categories.name AS category_name
    FROM posts
    LEFT JOIN categories
    ON posts.category_id = categories.id
    ORDER BY posts.id DESC
");

?>

<h2 class="mb-4">Artikel Terbaru</h2>

<div class="row">
<?php while($post = mysqli_fetch_assoc($query)) : ?>

    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100 shadow-sm text-bg-dark">
            <div class="card-body d-flex flex-column">

                <h3 class="card-title">
                    <?= $post['title']; ?>
                </h3>

                <small class="text-muted">
                    Kategori:
                    <?= $post['category_name']; ?>
                </small>

                <p class="mt-3 flex-grow-1">
                    <?= substr($post['content'],0,120); ?>...
                </p>

                <a
                    href="post.php?id=<?= $post['id']; ?>"
                    class="btn btn-primary mt-auto"
                >
                    Baca Selengkapnya
                </a>

            </div>
        </div>
    </div>

<?php endwhile; ?>
</div>

<!-- FOOTER -->
<div class="text-center mt-5 mb-3 text-muted">
    © 2026 Blogspots - Dibuat dengan PHP & Bootstrap 5
</div>

<?php include 'layout/footer.php'; ?>