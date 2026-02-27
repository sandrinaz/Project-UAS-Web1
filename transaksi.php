<?php
include 'koneksi.php';
session_start();

if(isset($_POST['bayar'])){
    $kode   = $_POST['kode_barang'];
    $qty    = $_POST['jumlah'];
    
    // Ambil harga barang dari tabel barang
    $barang = mysqli_query($conn, "SELECT harga FROM barang WHERE kode_barang='$kode'");
    $b      = mysqli_fetch_array($barang);
    $total  = $b['harga'] * $qty;

    $query = mysqli_query($conn, "INSERT INTO transaksi (kode_barang, jumlah, total_harga) VALUES ('$kode', '$qty', '$total')");
    if($query) echo "<script>alert('Transaksi Berhasil!'); window.location='laporan.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="card mx-auto shadow-sm" style="max-width: 500px;">
        <div class="card-body">
            <h4 class="mb-4">Input Transaksi</h4>
            <form method="POST">
                <div class="mb-3">
                    <label>Pilih Kode Barang</label>
                    <select name="kode_barang" class="form-control">
                        <?php
                        $brg = mysqli_query($conn, "SELECT * FROM barang");
                        while($row = mysqli_fetch_array($brg)){
                            echo "<option value='{$row['kode_barang']}'>{$row['kode_barang']} - {$row['nama_barang']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Jumlah Beli</label>
                    <input type="number" name="jumlah" class="form-control" required>
                </div>
                <button type="submit" name="bayar" class="btn btn-primary w-100">Proses Bayar</button>
            </form>
        </div>
    </div>
</body>
</html>