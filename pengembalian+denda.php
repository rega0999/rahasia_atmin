<?php
include '../koneksi.php';
date_default_timezone_set('Asia/Jakarta');

$id = $_GET['id'];
$buku = $_GET['buku'];

$tgl_sekarang = date('Y-m-d H:i:s');

// ambil data transaksi dulu
$ambil = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE id_transaksi='$id'");
$data_transaksi = mysqli_fetch_assoc($ambil);

$tgl_batas = $data_transaksi['tgl_kembali']; // batas pengembalian

$denda = 0;
$terlambat = floor((strtotime($tgl_sekarang) - strtotime($tgl_batas)) / 86400);

if($terlambat > 0){
    $denda = $terlambat * 1000; // denda 1000 per hari
}

// update transaksi
$query = "UPDATE transaksi 
SET 
tgl_kembali='$tgl_sekarang',
denda='$denda',
status_transaksi='Pengembalian' 
WHERE id_transaksi='$id'";

$data = mysqli_query($koneksi, $query);

if($data){
    mysqli_query($koneksi,"UPDATE buku SET status='tersedia' WHERE id_buku='$buku'");

    if($denda > 0){
        echo "<script>alert('⚠ Terlambat $terlambat hari. Denda Rp$denda'); window.location.assign('?halaman=history');</script>";
    }else{
        echo "<script>alert('✅ Buku sudah dikembalikan'); window.location.assign('?halaman=history');</script>";
    }
}
?>

denda pengembalian