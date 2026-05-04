<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori - UTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config/database.php';

    $errors = [];
    $kode = '';
    $nama = '';
    $deskripsi = '';
    $status = 'Aktif';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // TODO: Ambil dan sanitasi data dari form
        $kode = trim(htmlspecialchars($_POST['kode_kategori']));
        $nama = trim(htmlspecialchars($_POST['nama_kategori']));
        $deskripsi = trim(htmlspecialchars($_POST['deskripsi']));
        $status = $_POST['status'];
        // TODO: Validasi kode kategori
        if(empty($kode)){
            $errors[] = "Kode kategori wajib diisi";
        } elseif(strlen($kode) < 4 || strlen($kode) > 10){
            $errors[] = "Kode kategori harus 4-10 karakter";
        } elseif(substr($kode, 0, 4) != 'KAT-'){
            $errors[] = "Kode kategori harus diawali KAT-";
        }
        // TODO: Validasi nama kategori
        if(empty($nama)){
            $errors[] = "Nama kategori wajib diisi";
        } elseif(strlen($nama) < 3){
            $errors[] = "Nama kategori minimal 3 karakter";
        } elseif(strlen($nama) > 50){
            $errors[] = "Nama kategori maksimal 50 karakter";
        }

        // TODO: Validasi deskripsi
        if(!empty($deskripsi) && strlen($deskripsi) > 200){
            $errors[] = "Deskripsi maksimal 200 karakter";
        }
        // TODO: Cek duplikasi kode
        if(empty($errors)){
            $cek = $conn->prepare("SELECT id_kategori FROM kategori WHERE kode_kategori = ?");
            $cek->bind_param("s", $kode);
            $cek->execute();
            $cek->store_result();
            if($cek->num_rows > 0){
                $errors[] = "Kode kategori sudah ada, gunakan kode lain";
            }
            $cek->close();
        }
        // TODO: Jika tidak ada error, insert data
        if(empty($errors)){
            $insert = $conn->prepare("INSERT INTO kategori (kode_kategori, nama_kategori, deskripsi, status) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $kode, $nama, $deskripsi, $status);
            // TODO: Redirect jika berhasil
            if($insert->execute()){
                header("Location: index.php?pesan=sukses_tambah");
                exit();
            } else {
                $errors[] = "Gagal menyimpan data, coba lagi";
            }
            $insert->close();
        }
    }
    ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Tambah Kategori Baru</h4>
                    </div>
                    <div class="card-body">
                        <!-- TODO: Tampilkan error jika ada -->
                        <?php if(!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach($errors as $err): ?>
                                        <li><?= $err ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <!-- TODO: Form fields -->
                            <div class="mb-3">
                                <label class="form-label">Kode Kategori</label>
                                <input type="text" name="kode_kategori" class="form-control" value="<?= $kode ?>" placeholder="contoh: KAT-001">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Kategori</label>
                                <input type="text" name="nama_kategori" class="form-control" value="<?= $nama ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="3"><?= $deskripsi ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" value="Aktif" <?= $status == 'Aktif' ? 'checked' : '' ?>>
                                    <label class="form-check-label">Aktif</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" value="Nonaktif" <?= $status == 'Nonaktif' ? 'checked' : '' ?>>
                                    <label class="form-check-label">Nonaktif</label>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="index.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>