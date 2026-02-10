<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>📚 <?= $title ?></h1>
                <p style="color: #666; margin-top: 5px;">Daftar mahasiswa yang terdaftar</p>
            </div>
            <a href="/mahasiswa/create" class="btn">➕ Tambah Mahasiswa</a>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                ✅ <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if(count($mahasiswa) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Waktu Ditambahkan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($mahasiswa as $index => $mhs): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><strong><?= esc($mhs['nim']) ?></strong></td>
                            <td><?= esc($mhs['nama']) ?></td>
                            <td><?= esc($mhs['kelas']) ?></td>
                            <td><?= date('d M Y H:i', strtotime($mhs['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-data">
                <i>📭</i>
                <p>Belum ada data mahasiswa.</p>
                <p style="font-size: 0.9em; margin-top: 10px;">Klik tombol "Tambah Mahasiswa" untuk menambahkan data.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>