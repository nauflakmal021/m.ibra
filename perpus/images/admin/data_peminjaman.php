<?php
include '../koneksi.php';

$query = $query_peminjaman = mysqli_query(
    $conn,
    "SELECT peminjaman.*, anggota.Nama_Anggota, buku.Judul_Buku 
    FROM peminjaman 
    INNER JOIN anggota
    ON anggota.Id_Anggota = peminjaman.Id_Anggota
    INNER JOIN buku
    ON buku.Id_Buku = peminjaman.Id_Buku"
);
$no = 1;


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="../css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
<h1 class="mt-4 ms-5 me-3">Data Peminjaman</h1>
<div class="breadcrumb mb-4 ms-5 me-3">
    <span class="breadcrumb-item active">Dashboard / Tampilkan Data Peminjaman</span>
</div>
<div class="card mb-4 ms-5 me-3">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Tabel Data Peminjaman
    </div>
    <div class="card-body">
        <a href="index.php?page=input_peminjaman" class="btn btn-primary mb-3">
            <i class="fas fa-plus me-1"></i> Tambah Peminjaman
        </a>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>

                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?= $no++; ?></td>

                    <td><?= $data['Nama_Anggota']; ?></td>
                    <td><?= $data['Judul_Buku']; ?></td>
                    <td><?= $data['Tanggal_Peminjaman']; ?></td>
                    <td>
                        <a href="index.php?page=edit_peminjaman&id=<?= $data['Id_Peminjaman']; ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="index.php?page=hapus_buku&id=<?= $data['Id_Buku']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                        <a href="index.php?page=kembali&id=<?= $data['Id_Peminjaman']; ?>" class="btn btn-info btn-sm"> <i class="fas fa-undo"></i> kembali
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>