<?php
    include '../koneksi.php';
    $id_peminjaman = $_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $tanggal_kembali = $_POST['Tanggal_Kembali'];
        $status = $_POST['Status'];
        $update_query = "UPDATE peminjaman SET Tanggal_Kembali='$tanggal_kembali', Status='$status' WHERE Id_Peminjaman='$id_peminjaman'";
        if (mysqli_query($conn, $update_query)) {
            echo "<script>alert('Buku berhasil dikembalikan'); window.location.href = 'index.php?page=data_kembali';</script>";
            exit();
    } else {
        echo "<script>alert('Gagal mengembalikan buku');</script>";
    }
}

$query = mysqli_query($conn, "
    SELECT 
        peminjaman.*, 
        anggota.Nama_Anggota, 
        buku.Judul_Buku
    FROM peminjaman
    INNER JOIN anggota 
        ON anggota.Id_Anggota = peminjaman.Id_Anggota
    INNER JOIN buku
        ON buku.Id_Buku = peminjaman.Id_Buku
    WHERE peminjaman.Id_Peminjaman = '$id_peminjaman'
");

$data = mysqli_fetch_array($query);
?>

<h1 class="mt-4 ms-5 me-3">Edit Pengembalian  Buku</h1>
<div class="breadcrumb mb-4 ms-5 me-3">
    <span class="breadcrumb-item active">Dashboard / Edit Pengembalian  Buku</span>
</div>
<div class="card mb-4 ms-5 me-3">
    <div class="card-header">
        <i class="fas fa-edit me-1"></i>
        Form Pengembalian Buku Perpustakaan
    </div>
    <div class="card-body">
        <form method="post" action="">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id_peminjaman); ?>">

            <div class="form-floating mb-3">
                <input class="form-control" type="text"  value="<?= htmlspecialchars($data['Nama_Anggota']); ?>" readonly>
                <label>Nama Anggota</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" type="text"  value="<?= htmlspecialchars($data['Judul_Buku']); ?>" readonly>
                <label>Judul Buku</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" type="date"  value="<?= htmlspecialchars($data['Tanggal_Peminjaman']); ?>" readonly>
                <label>Tanggal Peminjaman</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" type="date" name="Tanggal_Kembali" required value="<?= htmlspecialchars($data['Tanggal_Kembali'] ?: date('Y-m-d')); ?>">
                <label>Tanggal Kembali</label>
            </div>

<div class="form-floating mb-3">
    <select class="form-select" id="inputStatus" name="status" required>
        <option value="">===Pilih Status===</option>

        <option value="Dipinjam"
            <?= (isset($data['Status']) && $data['Status'] == 'Dipinjam') ? 'selected' : ''; ?>>
            Dipinjam
        </option>

        <option value="Dikembalikan"
            <?= (isset($data['Status']) && $data['Status'] == 'Dikembalikan') ? 'selected' : ''; ?>>
            Dikembalikan
        </option>
    </select>

    <label for="inputStatus">Status</label>
</div>

<div class="mt-4 mb-3">
    <div class="d-flex justify-content-between">
        <input type="submit"
            class="btn btn-warning"
            value="Simpan Pengembalian">
            <a href="index.php?page=data_peminjaman" class="btn btn-secondary">Batal</a>
    </div>
</div>
</form>
</div>
</div>
