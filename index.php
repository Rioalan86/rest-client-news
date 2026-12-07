
<?php

include("config/config.php");

// URL Public API NewsAPI
$url = "https://newsapi.org/v2/everything?q=Indonesia&sortBy=publishedAt&pageSize=20&apiKey=" . NEWS_API_KEY;

// Mengambil data dari API
$data = http_request_get($url);

// Mengubah JSON menjadi array
$hasil = $data ? json_decode($data, true) : null;

// DEBUG RESPONS API
$hasil = $data ? json_decode($data, true) : null;

$articles = [];

if ($hasil && isset($hasil['status']) && $hasil['status'] === 'ok') {
    $articles = $hasil['articles'] ?? [];
}

// Memeriksa hasil request
$articles = [];

if ($hasil && isset($hasil['status']) && $hasil['status'] === 'ok') {
    $articles = $hasil['articles'] ?? [];
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Berita Indonesia</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .navbar {
            background-color: #123b66;
        }

        .news-card {
            height: 100%;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
        }

        .news-card:hover {
            transform: translateY(-5px);
        }

        .news-image {
            height: 200px;
            object-fit: cover;
        }

        .news-title {
            font-size: 17px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            BERITA INDONESIA
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link active" href="index.php">Home</a>
        </div>
    </div>
</nav>

<!-- Header -->
<div class="container mt-4 mb-4">
    <div class="p-4 bg-white rounded shadow-sm">
        <h2 class="fw-bold">Berita Terbaru Indonesia</h2>
        <p class="text-muted mb-0">
            Informasi berita terkini dari berbagai sumber
            menggunakan Public API NewsAPI.
        </p>
    </div>
</div>

<!-- Daftar Berita -->
<div class="container mb-5">

    <div class="row g-4">

        <?php if (empty($articles)) { ?>

            <div class="col-12">
                <div class="alert alert-warning">
                    Berita belum dapat ditampilkan.
                    Periksa API Key, koneksi internet,
                    dan status API NewsAPI.
                </div>
            </div>

        <?php } else { ?>

            <?php foreach ($articles as $row) { ?>

                <div class="col-md-4 col-lg-3">

                    <div class="card news-card shadow-sm">

                        <img
                            src="<?php echo htmlspecialchars($row['urlToImage'] ?? 'https://placehold.co/600x400?text=No+Image'); ?>"
                            class="card-img-top news-image"
                            alt="Gambar berita"
                        >

                        <div class="card-body d-flex flex-column">

                            <p class="text-primary small mb-2">
                                <?php echo htmlspecialchars($row['source']['name'] ?? 'Sumber berita'); ?>
                            </p>

                            <h5 class="news-title">
                                <?php echo htmlspecialchars($row['title'] ?? 'Tanpa judul'); ?>
                            </h5>

                            <p class="text-muted small">
                                <?php echo htmlspecialchars($row['author'] ?? 'Penulis tidak diketahui'); ?>
                            </p>

                            <p class="card-text small">
                                <?php echo htmlspecialchars(substr($row['description'] ?? 'Tidak ada deskripsi.', 0, 120)); ?>
                            </p>

                            <a
                                href="<?php echo htmlspecialchars($row['url'] ?? '#'); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary mt-auto"
                            >
                                Baca Selengkapnya
                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } ?>

    </div>

</div>

<!-- Footer -->
<footer class="text-center p-3 bg-dark text-white">
    <p class="mb-0">
        &copy; 2026 Berita Indonesia | REST Client PHP cURL
    </p>
</footer>

</body>
</html>
