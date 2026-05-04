<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kategori - UTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config/database.php';

    // Query data kategori
    $sql = "SELECT * FROM kategori ORDER BY id_kategori DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    // Cek hasil query
    $jumlah = $result->num_rows;
    ?>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Kategori Buku</h2>
            <a href="create.php" class="btn btn-primary">Tambah Kategori</a>
        </div>

        <!-- Tampilkan pesan sukses/error jika ada -->
        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses_hapus'): ?>
            <div class="alert alert-success">Data berhasil dihapus.</div>
        <?php elseif (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses_tambah'): ?>
            <div class="alert alert-success">Data berhasil ditambahkan.</div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th width="100">Kode</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th width="100">Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Loop data dan tampilkan
                        $no = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . htmlspecialchars($row['kode_kategori']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama_kategori']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
                            if ($row['status'] == 'Aktif') {
                                echo "<td><span class='badge bg-success'>Aktif</span></td>";
                            } else {
                                echo "<td><span class='badge bg-danger'>Nonaktif</span></td>";
                            }

                            echo "<td>
                                <a href='edit.php?id=" . $row['id_kategori'] . "' class='btn btn-warning btn-sm'>Edit</a>
                                <button onclick='confirmDelete(" . $row['id_kategori'] . ")' class='btn btn-danger btn-sm'>Hapus</button>
                            </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function confirmDelete(id) {
        if (confirm('Yakin ingin menghapus kategori ini?')) {
            window.location.href = 'delete.php?id=' + id;
        }
    }
    </script>
</body>
</html>