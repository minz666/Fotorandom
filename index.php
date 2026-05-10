<?php
// Folder tempat foto disimpan
$folder = "images/";

// Ekstensi gambar yang diizinkan
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Ambil semua file gambar dari folder
$images = [];

if (is_dir($folder)) {
    $files = scandir($folder);

    foreach ($files as $file) {
        $filePath = $folder . $file;
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (is_file($filePath) && in_array($extension, $allowedExtensions)) {
            $images[] = $filePath;
        }
    }
}

// Pilih gambar random
$randomImage = null;

if (!empty($images)) {
    $randomImage = $images[array_rand($images)];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foto Random</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #111;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            text-align: center;
            padding: 20px;
        }

        img {
            max-width: 90vw;
            max-height: 75vh;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        button {
            margin-top: 20px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            background: #00aaff;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #008ecc;
        }

        .error {
            color: #ff7777;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Foto Random</h1>

    <?php if ($randomImage): ?>
        <img src="<?= htmlspecialchars($randomImage) ?>" alt="Foto Random">
        <br>
        <button onclick="location.reload()">Tampilkan Foto Lain</button>
    <?php else: ?>
        <p class="error">Tidak ada foto di folder images.</p>
    <?php endif; ?>
</div>

</body>
</html>
