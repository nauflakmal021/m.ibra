<?php
include '../koneksi.php';

$id = $_GET['id'];

// Ambil data peminjaman berdasarkan id
$query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE Id_Peminjaman = '$id'
");

$data = mysqli_fetch_assoc($query);

// Query data anggota
$query_anggota = mysqli_query($conn, "SELECT * FROM anggota
");

// Query data buku
$query_buku = mysqli_query($conn, "SELECT * FROM buku
");

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_anggota = $_POST['id_anggota'];
    $id_buku = $_POST['id_buku'];
    $tanggal_peminjaman = $_POST['tanggal_peminjaman'];

    $update = mysqli_query($conn, "
        UPDATE peminjaman SET
            Id_Anggota = '$id_anggota',
            Id_Buku = '$id_buku',
            Tanggal_Peminjaman = '$tanggal_peminjaman'
        WHERE Id_Peminjaman = '$id'
    ");

    

    if ($update) {

        echo "<script>
            alert('Data berhasil diubah');
            window.location.href = 'index.php?page=data_peminjaman';
        </script>";

        exit;

    } else {

        echo "<script>
            alert('Gagal mengubah data: " . mysqli_error($conn) . "');
        </script>";
    }
}
?>

<h1 class="mt-4 ms-5 me-3">Edit Data Peminjaman</h1>

<div class="breadcrumb mb-4 ms-5 me-3">
    <span class="breadcrumb-item active">
        Dashboard / Edit Data Peminjaman
    </span>
</div>

<div class="card mb-4 ms-5 me-3">

    <div class="card-header">
        <i class="fas fa-edit me-1"></i>
        Form Edit Data Peminjaman Buku Perpustakaan
    </div>

    <div class="card-body">

        <form method="post" action="">

            <!-- Nama Anggota -->
            <div class="form-floating mb-3">

                <select class="form-select" name="id_anggota" required>

                    <option value="">==== Pilih Anggota ====</option>

                    <?php while($anggota = mysqli_fetch_assoc($query_anggota)) { ?>

                        <option 
                            value="<?= $anggota['Id_Anggota']; ?>"

                            <?= ($anggota['Id_Anggota'] == $data['Id_Anggota']) 
                            ? 'selected' : ''; ?>
                        >

                            <?= $anggota['Nama_Anggota']; ?>

                        </option>

                    <?php } ?>

                </select>

                <label>Nama Anggota</label>

            </div>

            <!-- Judul Buku -->
            <div class="form-floating mb-3">

                <select class="form-select" name="id_buku" required>

                    <option value="">==== Pilih Buku ====</option>

                    <?php while($buku = mysqli_fetch_assoc($query_buku)) { ?>

                        <option 
                            value="<?= $buku['Id_Buku']; ?>"

                            <?= ($buku['Id_Buku'] == $data['Id_Buku']) 
                            ? 'selected' : ''; ?>
                        >

                            <?= $buku['Judul_Buku']; ?>

                        </option>

                    <?php } ?>

                </select>

                <label>Judul Buku</label>

            </div>

            <!-- Tanggal Peminjaman -->
            <div class="form-floating mb-3">

                <input 
                    class="form-control"
                    type="date"
                    name="tanggal_peminjaman"
                    value="<?= $data['Tanggal_Peminjaman']; ?>"
                    required
                >

                <label>Tanggal Peminjaman</label>

            </div>

            <!-- Tombol -->
            <div class="mt-4 mb-3">

                <div class="d-flex justify-content-between">

                    <input 
                        type="submit"
                        class="btn btn-warning btn-block"
                        value="Simpan Perubahan"
                    >

                    <a 
                        href="index.php?page=data_peminjaman"
                        class="btn btn-secondary btn-block"
                    >
                        Batal
                    </a>

                </div>

            </div>

        </form>

    </div>

</div>