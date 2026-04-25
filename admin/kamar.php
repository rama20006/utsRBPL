<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// TAMBAH
if(isset($_POST['tambah'])){
    mysqli_query($conn,"INSERT INTO kamar (no_kamar,harga,status) 
    VALUES('$_POST[no]','$_POST[harga]','kosong')");
}

// HAPUS
if(isset($_GET['hapus'])){
    mysqli_query($conn,"DELETE FROM kamar WHERE id=$_GET[hapus]");
}

// EDIT
if(isset($_POST['edit'])){
    mysqli_query($conn,"UPDATE kamar SET 
        no_kamar='$_POST[no]',
        harga='$_POST[harga]'
        WHERE id='$_POST[id]'
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="admin-modern.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0b0f19; color: #f8fafc; }
        .form-control { background: rgba(17, 24, 39, 0.8); border: 1px solid #334155; color: #f8fafc; }
        .form-control:focus { background: rgba(17, 24, 39, 1); border-color: #06b6d4; color: #f8fafc; box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15); }
        .btn-primary { background: linear-gradient(135deg, #06b6d4, #3b82f6); border: none; }
        .btn-primary:hover { background: linear-gradient(135deg, #0891b2, #2563eb); }
        .table { color: #94a3b8; }
        .table thead th { background: linear-gradient(135deg, #1f2937, #111827); color: #f8fafc; border-color: rgba(255,255,255,0.08); }
        .table tbody td { border-color: rgba(255,255,255,0.06); }
        .table tbody tr:hover { background: rgba(6, 182, 212, 0.05); color: #f8fafc; }
        .card { background: #1f2937; border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; }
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

<h3 class="mb-4" style="color: #f8fafc;">Kelola Kamar</h3>

<!-- FORM TAMBAH -->
<div class="card mb-4 shadow">
<div class="card-body">

<form method="POST" class="row g-3">
    <div class="col-md-4">
        <input name="no" class="form-control" placeholder="No Kamar" required>
    </div>
    <div class="col-md-4">
        <input name="harga" class="form-control" placeholder="Harga" required>
    </div>
    <div class="col-md-4">
        <button name="tambah" class="btn btn-primary w-100 py-2"><i class="fas fa-plus me-2"></i>Tambah</button>
    </div>
</form>

</div>
</div>

<!-- TABEL -->
<div class="card shadow">
<div class="card-body">

<table class="table table-hover">
<thead>
<tr>
<th>No</th>
<th>No Kamar</th>
<th>Harga</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$no=1;
$data=mysqli_query($conn,"SELECT * FROM kamar");
while($d=mysqli_fetch_array($data)){
?>
<tr>
<td><?= $no++ ?></td>
<td style="color: #06b6d4;"><?= $d['no_kamar'] ?></td>
<td style="color: #06b6d4;">Rp <?= number_format($d['harga']) ?></td>
<td>
    <?php if($d['status']=='kosong'): ?>
        <span class="badge rounded-pill" style="background: rgba(16,185,129,0.2); color: #34d399;">Kosong</span>
    <?php else: ?>
        <span class="badge rounded-pill" style="background: rgba(244,63,94,0.2); color: #fb7185;">Terisi</span>
    <?php endif; ?>
</td>
<td>
<a href="?hapus=<?= $d['id'] ?>" class="btn btn-sm" style="background: rgba(244,63,94,0.15); color: #f43f5e;"
onclick="return confirm('Hapus kamar?')"><i class="fas fa-trash-alt me-1"></i>Hapus</a>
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

</body>
</html>

