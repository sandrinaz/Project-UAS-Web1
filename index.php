<?php 
include 'koneksi.php';
session_start();

// Proteksi login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){ 
    header("location:login.php"); 
    exit();
}

// Mengambil nama user dari session agar profile tidak error
$nama_user = isset($_SESSION['name']) ? $_SESSION['name'] : "Julia Emelyana";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>POS System - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; }
        /* Sidebar */
        .sidebar { background-color: #2c3e50; min-height: 100vh; width: 240px; position: fixed; color: white; }
        .sidebar h3 { padding: 20px; font-size: 20px; border-bottom: 1px solid #34495e; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background-color: #34495e; color: white; border-left: 4px solid #3498db; }
        /* Main Content */
        .main-content { margin-left: 240px; width: calc(100% - 240px); }
        .header { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; border-bottom: 1px solid #ddd; }
        .content-inner { padding: 30px; }
        .card-custom { background: white; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); padding: 25px; }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar">
        <h3>Dashboard</h3>
        <a href="Home.php">Home</a>
        <a href="index.php" class="active"> List Produk</a>
        <a href="customer.php"> Customer</a>
        <a href="transaksi.php"> Transaksi</a>
        <a href="laporan.php"> Laporan</a>
        <hr class="mx-3">
        <a href="logout.php" class="text-danger fw-bold">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="header shadow-sm">
            <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle rounded-pill px-4" type="button" data-bs-toggle="dropdown">
                    Profile: <strong><?php echo $nama_user; ?></strong>
                </button>
                <ul class="dropdown-menu shadow border-0">
                    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>

        <div class="content-inner">
            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Daftar Barang Toko</h5>
                    <a href="tambah.php" class="btn btn-success btn-sm">+ Tambah Produk</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle border">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sql = mysqli_query($conn, "SELECT * FROM barang");
                            while($d = mysqli_fetch_array($sql)){
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="text-center"><?= $d['kode_barang']; ?></td>
                                <td><?= $d['nama_barang']; ?></td>
                                <td class="text-end">Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
                                <td class="text-center"><?= $d['stok']; ?></td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $d['id_barang']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="hapus.php?id=<?= $d['id_barang']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                                       Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>