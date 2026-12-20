<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistem Apotek' ?> - Apotek Sehat</title>
    <link rel="stylesheet" href="/apotek_pdo/assets/style.css">
</head>
<body>

    <nav class="navbar">
        <h1>Apotek Sehat</h1>
        <ul>
            <li>
                <a href="/apotek_pdo/index.php">Dashboard</a>
<a href="/apotek_pdo/kategori/index.php">Kategori Obat</a>
<a href="/apotek_pdo/obat/index.php">Data Obat</a>
            </li>
        </ul>
    </nav>

    <div class="container">
        <!-- Tempat konten halaman spesifik dirender -->
        <?= $content ?>
    </div>

</body>
</html>
