<?php
include 'koneksi.php';
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container card p-4">
        <h4 class="fw-bold mb-4 text-center">LAPORAN PENJUALAN</h4>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Waktu</th>
                    <th>Kode Barang</th>
                    <th>Qty</th>
                    <th>Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tgl_transaksi DESC");
                while($d = mysqli_fetch_array($sql)){
                    echo "<tr>
                        <td>{$d['tgl_transaksi']}</td>
                        <td>{$d['kode_barang']}</td>
                        <td>{$d['jumlah']}</td>
                        <td>Rp ".number_format($d['total_harga'],0,',','.')."</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
        <button onclick="window.print()" class="btn btn-success">Cetak Laporan</button>
    </div>
</body>
</html>