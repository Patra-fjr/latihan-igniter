<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f5f5f5;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        p {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transform: translateY(-5px);
            transition: all 0.3s;
        }

        .card-header {
            font-size: 18px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .card-body {
            color: #333;
        }

        .card-body p {
            text-align: left;
            margin: 8px 0;
        }

        .label {
            font-weight: bold;
            color: #666;
        }
    </style>
</head>
<body>
    <h1><?= $title ?></h1>
    <p>Ini adalah halaman nama mahasiswa</p>

    <div class="card-container">
        <?php $no = 1; ?>
        <?php foreach ($mahasiswa as $mhs): ?>
            <div class="card">
                <div class="card-header">Mahasiswa #<?= $no++ ?></div>
                <div class="card-body">
                    <p><span class="label">Nama:</span> <?= $mhs['nama'] ?></p>
                    <p><span class="label">NIM:</span> <?= $mhs['nim'] ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>