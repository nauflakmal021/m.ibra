<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_buku = $_POST['judul_buku'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $foto = null;

    if (!empty($_FILES['foto']['name'])) {
        $namaFoto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $ext = strtolower(pathinfo($namaFoto, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed)) {
            $fotoBaru = time() . '_' . $namaFoto;
            $path = "../images/admin/cover/" . $fotoBaru;

            if (move_uploaded_file($tmp, $path)) {
                $foto = $fotoBaru;
            } else {
                echo "<script>alert('Gagal upload foto');</script>";
            }
        } else {
            echo "<script>alert('Format foto harus JPG/JPEG/PNG');</script>";
        }
    }

    $insert = mysqli_query($conn, "
        INSERT INTO buku (Judul_Buku, Pengarang, Penerbit, Tahun_Terbit, Foto) 
        VALUES ('$judul_buku', '$pengarang', '$penerbit', '$tahun_terbit', '$foto')
    ");

    if ($insert) {
        echo "<script>
            alert('Data berhasil ditambahkan');
            window.location.href = 'index.php?page=data_buku';
        </script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<h1 class="mt-4 ms-5 me-3">Tambah Data Buku</h1>
<div class="breadcrumb mb-4 ms-5 me-3">
    <span class="breadcrumb-item active">Dashboard / Tambah Data Buku</span>
</div>
<div class="card mb-4 ms-5 me-3">
    <div class="card-header">
        <i class="fas fa-plus me-1"></i>
        Form Tambah Data Buku Perpustakaan
    </div>
    <div class="card-body">
        <form method="post" action="tambah_buku.php" enctype="multipart/form-data">
            <div class="form-floating mb-3">
                <input class="form-control" id="inputName" type="text" placeholder="Masukkan Judul Buku" name="judul_buku" required />
                <label for="inputName">Judul Buku</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputPengarang" type="text" placeholder="Masukkan Nama Pengarang" name="pengarang" required />
                <label for="inputPengarang">Pengarang</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputPenerbit" type="text" placeholder="Masukkan Nama Penerbit" name="penerbit" required />
                <label for="inputPenerbit">Penerbit</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputTahun" type="number" placeholder="Masukkan Tahun Terbit" name="tahun_terbit" required />
                <label for="inputTahun">Tahun Terbit</label>
            </div>
            <div class="mb-3">
                <label for="inputFoto" class="form-label">Foto Cover Buku</label>
                <input type="file" class="form-control" id="inputFoto" name="foto" accept="image/jpg,image/jpeg,image/png">
            </div>
            <div class="mt-4 mb-3">
                <div class="d-flex justify-content-between">
                    <input type="submit" class="btn btn-primary btn-block" value="Tambah Data">
                    <input type="reset" class="btn btn-danger btn-block" value="Reset Data">
                </div>
            </div>
        </form>
    </div>
</div>