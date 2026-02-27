<?php
include 'koneksi.php';
session_start();

// Proteksi halaman
if($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// Proses jika tombol Simpan diklik
if(isset($_POST['simpan'])){
    $kode   = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kat    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga  = $_POST['harga'];
    $stok   = $_POST['stok'];
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);

    $query = mysqli_query($conn, "INSERT INTO barang (kode_barang, nama_barang, kategori, harga, stok, satuan) 
                                 VALUES ('$kode', '$nama', '$kat', '$harga', '$stok', '$satuan')");

    if($query){
        echo "<script>alert('Data Berhasil Ditambah!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal Menambah Data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk - POS System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; padding: 40px; }
        .card-tambah { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); max-width: 600px; margin: auto; }
    </style>
</head>
<body>
    <div class="card-tambah">
        <h4 class="mb-4 fw-bold">Tambah Produk Baru</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: K001" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_barang" class="form-control" placeholder="Nama Barang" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" placeholder="Minuman/Snack">
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" class="form-control" placeholder="pcs/box">
            </div>
            <button type="submit" name="simpan" class="btn btn-success w-100">Simpan Produk</button>
            <a href="index.php" class="btn btn-light w-100 mt-2">Batal</a>
        </form>
    </div>
</body>
</html>