<?php
include '../koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM anggota WHERE Id_Anggota = '$id'");
$data = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_anggota = $_POST['Nama_Anggota'];
    $alamat = $_POST['Alamat'];
    $jenis_kelamin = $_POST['Jenis_Kelamin'];
    $email = $_POST['Email'];
    $password = $_POST['Password'];

    

    $update = mysqli_query($conn, "
        UPDATE anggota SET 
            Nama_Anggota = '$nama_anggota', 
            Alamat = '$alamat', 
            Jenis_Kelamin = '$jenis_kelamin', 
            Email = '$email', 
            Password = '$password' 
        WHERE Id_Anggota = '$id'
    ");

    if ($update) {
        echo "<script>
            alert('Data berhasil diubah');
            window.location.href = 'index.php?page=data_anggota';
        </script>";
        exit;
    } else {
        echo "<script>alert('Gagal mengubah data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<h1 class="mt-4 ms-5 me-3">Edit Data Anggota</h1>
<div class="breadcrumb mb-4 ms-5 me-3">
    <span class="breadcrumb-item active">Dashboard / Edit Data Anggota</span>
</div>
<div class="card mb-4 ms-5 me-3">
    <div class="card-header">
        <i class="fas fa-edit me-1"></i>
        Form Edit Data Anggota Perpustakaan
    </div>
    <div class="card-body">
        <form method="post" action="" enctype="multipart/form-data">
            <div class="form-floating mb-3">
                <input class="form-control" id="inputNama_Anggota" type="text" placeholder="Masukkan Nama Anggota" name="Nama_Anggota" value="<?= $data['Nama_Anggota']; ?>" required />
                <label for="inputNama_Anggota">Nama Anggota</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputAlamat" type="text" placeholder="Masukkan Alamat" name="Alamat" value="<?= $data['Alamat']; ?>" required />
                <label for="inputAlamat">Alamat</label>
            </div>
            <div class="form-floating mb-3">
                <select class="form-select" id="inputJenis_Kelamin" type="text" placeholder="Masukkan Jenis Kelamin" name="Jenis_Kelamin" value="<?= $data['Jenis_Kelamin']; ?>" required />
                    <option value="">====Jenis Kelamin====</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                    </select>
                <label for="inputJenis_Kelamin">Jenis Kelamin</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputEmail" type="text" placeholder="Masukkan Email" name="Email" value="<?= $data['Email']; ?>" required />
                <label for="inputEmail">Email</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputPassword" type="text" placeholder="Masukkan Password" name="Password" value="<?= $data['Password']; ?>" required />
                <label for="inputPassword">Password</label>
            </div>
           
            <div class="mt-4 mb-3">
                <div class="d-flex justify-content-between">
                    <input type="submit" class="btn btn-warning btn-block" value="Simpan Perubahan">
                    <a href="index.php?page=data_anggota" class="btn btn-secondary btn-block">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>