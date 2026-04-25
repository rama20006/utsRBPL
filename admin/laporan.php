<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$bulan = $_GET['bulan'] ?? date('m');

// total pemasukan
$q = mysqli_query($conn,"
SELECT SUM(jumlah) as total 
FROM pembayaran 
WHERE status='lunas' AND MONTH(tanggal)='$bulan'
");
$total = mysqli_fetch_assoc($q)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="admin-modern.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0b0f19; color: #f8fafc; }
        .form-control { background: rgba(17, 24, 39, 0.8); border: 1px solid #334155; color: #f8fafc; }
        .form-control:focus { background: rgba(17, 24, 39, 1); border-color: #06b6d4; color: #f8fafc; box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15); }
        .btn-primary { background: linear-gradient(135deg, #06b6d4, #3b82f6); border: none; }
        .btn-success { background: linear-gradient(135deg, #10b981, #059669); border: none; }
        .table { color: #94a3b8; }
        .table thead th { background: linear-gradient(135deg, #1f2937, #111827); color: #f8fafc; border-color: rgba(255,255,255,0.08); }
        .table tbody td { border-color: rgba(255,255,255,0.06); }
        .table tbody tr:hover { background: rgba(6, 182, 212, 0.05); color: #f8fafc; }
        .card { background: #1f2937; border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; }
        .text-success { color: #34d399 !important; }
    </style>
</head>

<body style="background:#0b0f19;">

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <h4>Kost Admin</h4>
    <hr>
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="kamar.php">Kamar</a>
    <a href="pengajuan.php">Pengajuan</a>
    <a href="laporan.php">Laporan</a>
    <hr>
    <a href="../auth/logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">

<h3 class="mb-4" style="color: #f8fafc;">Laporan Keuangan</h3>

<!-- PEMBAYARAN PENDING -->
<div class="card shadow mb-4">
<div class="card-body">
    <h5 class="mb-3" style="color: #f8fafc;"><i class="fas fa-clock me-2" style="color: #f59e0b;"></i>Pembayaran Menunggu Konfirmasi</h5>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no=1;
        $pending=mysqli_query($conn,"
            SELECT p.*, h.nama 
            FROM pembayaran p
            JOIN penghuni h ON p.penghuni_id = h.id
            WHERE p.status='pending'
        ");
        while($d=mysqli_fetch_array($pending)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td style="color: #06b6d4;"><?= $d['nama'] ?></td>
            <td style="color: #06b6d4;">Rp <?= number_format($d['jumlah']) ?></td>
            <td><?= $d['tanggal'] ?></td>
            <td>
                <a href="?konfirmasi=<?= $d['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Konfirmasi pembayaran ini?')">Konfirmasi</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</div>
<?php
// Proses konfirmasi pembayaran
if(isset($_GET['konfirmasi'])){
    $id = intval($_GET['konfirmasi']);
    mysqli_query($conn, "UPDATE pembayaran SET status='lunas' WHERE id='$id'");
    $pemb = mysqli_fetch_assoc(mysqli_query($conn, "SELECT penghuni_id FROM pembayaran WHERE id='$id'"));
    if($pemb){
        $penghuni_id = $pemb['penghuni_id'];
        $penghuni = mysqli_fetch_assoc(mysqli_query($conn, "SELECT akun_id FROM penghuni WHERE id='$penghuni_id'"));
        if($penghuni){
            $akun_id = $penghuni['akun_id'];
            mysqli_query($conn, "INSERT INTO notifikasi(user_id,pesan) VALUES('$akun_id','Pembayaran Anda telah dikonfirmasi admin')");
        }
    }
    echo "<script>location.href='laporan.php';</script>";
    exit;
}
?>

<!-- FILTER -->
<div class="card shadow mb-4 p-3">
<form class="row g-2 align-items-center">
    <div class="col-auto">
        <input name="bulan" class="form-control" placeholder="Bulan (1-12)" value="<?= $bulan ?>">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary"><i class="fas fa-filter me-2"></i>Filter</button>
    </div>
</form>
</div>

<!-- TOTAL -->
<div class="card shadow mb-4">
<div class="card-body text-center py-5">
    <h5 style="color: #94a3b8;">Total Pemasukan Bulan <?= $bulan ?></h5>
    <h2 class="text-success mt-2">Rp <?= number_format($total ?? 0) ?></h2>
</div>
</div>

<!-- DETAIL -->
<div class="card shadow">
<div class="card-body">

<table class="table table-hover">
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Jumlah</th>
<th>Tanggal</th>
</tr>
</thead>

<tbody>
<?php
$no=1;
$data=mysqli_query($conn,"
SELECT p.*, h.nama 
FROM pembayaran p
JOIN penghuni h ON p.penghuni_id = h.id
WHERE status='lunas' AND MONTH(tanggal)='$bulan'
");

while($d=mysqli_fetch_array($data)){
?>
<tr>
<td><?= $no++ ?></td>
<td style="color: #06b6d4;"><?= $d['nama'] ?></td>
<td style="color: #06b6d4;">Rp <?= number_format($d['jumlah']) ?></td>
<td><?= $d['tanggal'] ?></td>
</tr>
<?php } ?>
</tbody>

</table>

</div>
</div>

</div>
</div>
</div>

</body>
</html>

