<?php
include '../koneksi.php';
session_start();
if(empty($_SESSION['id_anggota'])){
    header("Location: ../login-anggota.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Anggota - Aplikasi Perpustakaan Sekolah Digital</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <style>
        .card img{
            height:220px;
            object-fit:cover;
            border-radius:8px;
        }
        .card{
            border-radius:12px;
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-3 mb-4">

    <h4>Halaman Anggota - Aplikasi Perpustakaan Sekolah Digital</h4>

    <a href="dashboard.php" class="btn btn-primary text-white">Dashboard</a>
    <div class="btn-group">
    <button type="button" class="btn btn-primary dropdown-toggle text-white" data-bs-toggle="dropdown">
        Kategori
    </button>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="?kategori=all">Semua</a></li>
        <li><a class="dropdown-item" href="?kategori=pplg">PPLG</a></li>
        <li><a class="dropdown-item" href="?kategori=tjkt">TJKT</a></li>
    </ul>
</div>
    <a href="?halaman=history" class="btn btn-primary text-white">History Peminjaman</a>
    <a href="logout.php" class="btn btn-primary text-white">Logout</a>

    <div class="card p-4 mt-3">

    <?php
    $kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
    $halaman = isset($_GET['halaman']) ? $_GET['halaman'] : '';

    if(file_exists($halaman . ".php")){
        include $halaman . ".php";
    }else{
    ?>

    <h5>Selamat Datang <?= $_SESSION['nama_anggota']; ?> 👋</h5>

    <form action="?halaman=cari" method="post">
        <label class="text-muted">Yuk Cari Judul Buku</label>
        <input type="text" name="kunci" class="form-control mb-2" required placeholder="Masukan Judul Buku">
        <button type="submit" class="btn btn-primary">🔎 Cari</button>
    </form>

    </div>

    <!-- DAFTAR PEMINJAMAN -->
    <h4>Daftar Peminjaman Buku</h4>
    <table class="table table-bordered">
        <tr>
            <td>No</td>
            <td>Judul Buku</td>
            <td>Tanggal Pinjam</td>
            <td>Pengembalian</td>
        </tr>

        <?php
        $no = 1;
        $query = "SELECT * FROM transaksi,buku 
                  WHERE buku.id_buku=transaksi.id_buku 
                  AND transaksi.id_anggota=".$_SESSION['id_anggota']." 
                  AND status_transaksi='Peminjaman'";

        $data = mysqli_query($koneksi, $query);

        foreach($data as $peminjaman){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $peminjaman['judul_buku']; ?></td>
            <td><?= $peminjaman['tgl_pinjam']; ?></td>
            <td>
                <a class="btn btn-success"
                   href="?halaman=pengembalian&id=<?= $peminjaman['id_transaksi'] ?>&buku=<?= $peminjaman['id_buku'] ?>"
                   onclick="return confirm('Pengembalian Buku <?= $peminjaman['judul_buku'] ?>')">
                   🔄 Pengembalian
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <!-- DAFTAR BUKU -->
    <h4>Daftar Buku</h4>
    <div class="row">
        <?php
        if($kategori != "" && $kategori != "all"){
    $data_buku = mysqli_query($koneksi,"SELECT * FROM buku WHERE kategori='$kategori' ORDER BY id_buku DESC");
        }else{
        $data_buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku DESC");
        }
        foreach($data_buku as $buku){
        ?>
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm p-3">

                    <!-- FOTO COVER -->
                    <img src="../uploads/<?= !empty($buku['image']) ? $buku['image'] : 'no-image.png'; ?>"
                         class="img-fluid mb-3">

                    <h5><?= $buku['judul_buku']; ?></h5>

                    <p><strong>Pengarang :</strong> <?= $buku['pengarang']; ?></p>
                    <p><strong>Kategori :</strong> <?= $buku['kategori'] ?></p>
                    <p><strong>Tahun :</strong> <?= $buku['tahun_terbit']; ?></p>

                    <?php if($buku['status']=="tersedia"){ ?>
                        <span class="badge bg-success mb-2">✔ Tersedia</span>
                        <a href="?halaman=peminjaman&id=<?= $buku['id_buku'] ?>"
                           class="btn btn-primary text-white"
                           onclick="return confirm('Peminjaman Buku <?= $buku['judul_buku'] ?>?')">
                           📖 Pinjam Buku
                        </a>
                    <?php }else{ ?>
                        <span class="badge bg-danger mb-2">❌ Tidak Tersedia</span>
                        <a class="btn btn-primary text-white disabled">
                           📖 Pinjam Buku
                        </a>
                    <?php } ?>

                </div>
            </div>
        <?php } ?>
    </div>

    <?php } ?>

</div>

</body>
</html>