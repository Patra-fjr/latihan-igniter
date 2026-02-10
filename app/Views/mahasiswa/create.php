<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
</head>
<body>
    <div class="container">
        <h1>📝 <?= $title ?></h1>
        <p class="subtitle">Isi formulir di bawah ini untuk menambahkan data mahasiswa</p>

        <form action="/mahasiswa/store" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="nama">Nama Lengkap <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="nama" 
                    name="nama" 
                    placeholder="Masukkan nama lengkap"
                    value="<?= old('nama') ?>"
                    class="<?= isset($errors['nama']) ? 'input-error' : '' ?>"
                    required
                >
                <?php if(isset($errors['nama'])): ?>
                    <span class="error"><?= $errors['nama'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="nim">NIM <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="nim" 
                    name="nim" 
                    placeholder="Masukkan NIM"
                    value="<?= old('nim') ?>"
                    class="<?= isset($errors['nim']) ? 'input-error' : '' ?>"
                    required
                >
                <?php if(isset($errors['nim'])): ?>
                    <span class="error"><?= $errors['nim'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="kelas">Kelas <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="kelas" 
                    name="kelas" 
                    placeholder="Contoh: TI-3A"
                    value="<?= old('kelas') ?>"
                    class="<?= isset($errors['kelas']) ? 'input-error' : '' ?>"
                    required
                >
                <?php if(isset($errors['kelas'])): ?>
                    <span class="error"><?= $errors['kelas'] ?></span>
                <?php endif; ?>
            </div>

            <div class="btn-group">
                
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>

    <?php if(session()->getFlashdata('errors')): ?>
        <?php $errors = session()->getFlashdata('errors'); ?>
    <?php endif; ?>
</body>
</html>