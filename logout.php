<?php
// Memulai session
session_start();

// Menghapus semua data session yang ada (termasuk nama Julia)
session_unset();
session_destroy();

// Mengarahkan kembali ke halaman login dengan pesan sukses
echo "<script>
    alert('Anda telah berhasil logout.');
    window.location='login.php';
</script>";
exit();
?>