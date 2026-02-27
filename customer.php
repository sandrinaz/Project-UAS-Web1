<?php 
include 'koneksi.php';
session_start();

// Proteksi login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){ 
    header("location:login.php"); 
    exit();
}

// Ambil nama dari session
$nama_user = isset($_SESSION['name']) ? $_SESSION['name'] : "sandrina zulkarnaen";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Customer - POS System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; }
        .sidebar { background-color: #2c3e50; min-height: 100vh; width: 240px; position: fixed; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; }
        .sidebar a:hover { background-color: #34495e; color: white; }
        .sidebar a.active { background-color: #34495e; color: white; border-left: 4px solid #3498db; }
        .main-content { margin-left: 240px; width: calc(100% - 240px); }
        .header { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; border-bottom: 1px solid #ddd; }
        .content-inner { padding: 30px; }
        .card-custom { background: white; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); padding: 25px; }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar">
        <h3 class="p-3 fs-5 fw-bold border-bottom border-secondary">Dashboard</h3>
        <a href="Home.php">Home</a>
        <a href="index.php">List Produk</a>
        <a href="customer.php" class="active"> Customer</a>
        <a href="transaksi.php"> Transaksi</a>
        <a href="laporan.php">Laporan</a>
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
                    <h5 class="fw-bold m-0">Daftar Customer</h5>
                    <button class="btn btn-success btn-sm">+ Tambah Customer</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle border">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama Customer</th>
                                <th>telepon</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sql = mysqli_query($conn, "SELECT * FROM customer");
                            if(mysqli_num_rows($sql) > 0) {
                                while($row = mysqli_fetch_array($sql)){
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= $row['nama_customer']; ?></td>
                                    <td><?= $row['telepon']; ?></td>
                                    <td><?= $row['alamat']; ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-primary btn-sm">Edit</button>
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </td>
                                </tr>
                                <?php 
                                } 
                            } else {
                                echo "<tr><td colspan='5' class='text-center p-4'>Belum ada data customer.</td></tr>";
                            }
                            ?>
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