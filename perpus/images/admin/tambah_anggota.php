<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_anggota = $_POST['Nama_Anggota'];
    $alamat = $_POST['Alamat'];
    $jenis_kelamin = $_POST['Jenis_Kelamin'];
    $email = $_POST['Email'];
    $password = $_POST['Password'];

    // Generate Id_Anggota otomatis
    $result = mysqli_query($conn, "SELECT Id_Anggota FROM anggota ORDER BY Id_Anggota DESC LIMIT 1");
    $lastRow = mysqli_fetch_assoc($result);
    if ($lastRow) {
        $lastNum = intval(substr($lastRow['Id_Anggota'], 1));
        $id_anggota = 'B' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $id_anggota = 'B001';
    }

    $insert = mysqli_query($conn, "
        INSERT INTO anggota (Id_Anggota, Nama_Anggota, Alamat, Jenis_Kelamin, Email, Password) 
        VALUES ('$id_anggota', '$nama_anggota', '$alamat', '$jenis_kelamin', '$email', '$password')
    ");

    if ($insert) {
        echo "<script>
            alert('Data berhasil ditambahkan');
            window.location.href = 'index.php?page=data_anggota';
        </script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<h1 class="mt-4 ms-5 me-3">Tambah Data Anggota</h1>
<div class="breadcrumb mb-4 ms-5 me-3">
    <span class="breadcrumb-item active">Dashboard / Tambah Data Anggota</span>
</div>
<div class="card mb-4 ms-5 me-3">
    <div class="card-header">
        <i class="fas fa-plus me-1"></i>
        Form Tambah Data Anggota Perpustakaan
    </div>
    <div class="card-body">
        <form method="post" action="" enctype="multipart/form-data">
        <div class="form-floating mb-3">
                <input class="form-control" id="inputNama_Anggota" type="text" placeholder="Masukkan Nama Anggota" name="Nama_Anggota"  required />
                <label for="inputNama_Anggota">Nama Anggota</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputAlamat" type="text" placeholder="Masukkan Alamat" name="Alamat"  required />
                <label for="inputAlamat">Alamat</label>
            </div>
            <div class="form-floating mb-3">
                <select class="form-select" id="inputJenis_Kelamin" type="text" placeholder="Masukkan Jenis Kelamin" name="Jenis_Kelamin"  required />
                    <option value="">====Jenis Kelamin====</option>
                    <option value="Laki-Laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                    </select>
                <label for="inputJenis_Kelamin">Jenis Kelamin</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputEmail" type="text" placeholder="Masukkan Email" name="Email"  required />
                <label for="inputEmail">Email</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputPassword" type="text" placeholder="Masukkan Password" name="Password" required />
                <label for="inputPassword">Password</label>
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
