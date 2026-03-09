<?php
session_start();
include '../koneksi.php';
date_default_timezone_set("Asia/Jakarta");

$id = $_GET['id'];
$id_anggota = $_SESSION['id_anggota'];

$tgl_pinjam = date('Y-m-d H:i:s');
$tgl_kembali = date('Y-m-d H:i:s', strtotime('+7 days')); // batas pengembalian 7 hari

// cek jumlah buku yang sedang dipinjam
$cek = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah 
FROM transaksi 
WHERE id_anggota='$id_anggota' AND status_transaksi='Peminjaman'");

$data_cek = mysqli_fetch_assoc($cek);

if($data_cek['jumlah'] >= 2){
    echo "<script>
    alert('❌ Maksimal peminjaman hanya 2 buku');
    window.location.assign('dashboard.php');
    </script>";
    exit;
}

// jika masih kurang dari 2 maka boleh pinjam
$query = "INSERT INTO transaksi(id_anggota,id_buku,tgl_pinjam,tgl_kembali,denda,status_transaksi)
VALUES('$id_anggota','$id','$tgl_pinjam','$tgl_kembali','0','Peminjaman')";

$data = mysqli_query($koneksi, $query);

if($data){
    mysqli_query($koneksi,"UPDATE buku SET status='tidak' WHERE id_buku='$id'");
    echo "<script>
    alert('📚 Buku sudah dipinjam (batas kembali 7 hari)');
    window.location.assign('dashboard.php');
    </script>";
}
?>

untuk denda