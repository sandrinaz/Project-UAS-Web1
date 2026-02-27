<?php
include 'koneksi.php';
session_start();
if($_SESSION['status'] != "login") header("location:login.php");

// Ambil ID yang mau diedit
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_array($query);

// Jika tombol simpan ditekan
if(isset($_POST['update'])){
    $kode   = $_POST['kode_barang'];
    $nama   = $_POST['nama_barang'];
    $kat    = $_POST['kategori'];
    $harga  = $_POST['harga'];
    $stok   = $_POST['stok'];
    $satuan = $_POST['satuan'];

    $update = mysqli_query($conn, "UPDATE barang SET 
              kode_barang='$kode', nama_barang='$nama', kategori='$kat', 
              harga='$harga', stok='$stok', satuan='$satuan' 
              WHERE id_barang='$id'");

    if($update){
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang - Julia Emelyana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; padding: 40px; }
        .card-edit { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
    </style>
</head>
<body>
    <div class="card-edit">
        <h4 class="mb-4 fw-bold">Edit Data Produk</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" value="<?= $d['kode_barang'] ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_barang" class="form-control" value="<?= $d['nama_barang'] ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" value="<?= $d['kategori'] ?>">
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" value="<?= $d['harga'] ?>" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?= $d['stok'] ?>" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" class="form-control" value="<?= $d['satuan'] ?>">
            </div>
            <button type="submit" name="update" class="btn btn-primary w-100">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-light w-100 mt-2">Batal</a>
        </form>
    </div>
</body>
</html>