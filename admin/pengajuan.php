<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

/* =======================
   AKSI TERIMA
======================= */
if(isset($_GET['terima'])){
    $id = intval($_GET['terima']);

    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pengajuan WHERE id=$id"));
    if(!$p){
        echo "<script>alert('Pengajuan tidak ditemukan.');window.location.href='pengajuan.php';</script>";
        exit;
    }

    $c = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM calon WHERE id=$p[calon_id]"));
    if(!$c || empty($c['akun_id'])){
        echo "<script>alert('Data calon tidak lengkap (akun_id kosong). Tidak dapat memproses.');window.location.href='pengajuan.php';</script>";
        exit;
    }

    // ubah role jadi penghuni
    mysqli_query($conn,"UPDATE akun SET role='penghuni' WHERE id='{$c['akun_id']}'");

    // masuk ke penghuni
    mysqli_query($conn,"
        INSERT INTO penghuni 
        (akun_id,nama,no_hp,kamar_id,tanggal_masuk)
        VALUES ('{$c['akun_id']}','{$c['nama']}','{$c['no_hp']}','{$p['kamar_id']}',CURDATE())
    ");

    // kamar jadi terisi
    mysqli_query($conn,"UPDATE kamar SET status='terisi' WHERE id='{$p['kamar_id']}'");

    // update pengajuan
    mysqli_query($conn,"UPDATE pengajuan SET status='diterima' WHERE id=$id");

    // notifikasi
    mysqli_query($conn,"INSERT INTO notifikasi(user_id,pesan) 
        VALUES('{$c['akun_id']}','Pengajuan kamar kamu diterima')
    ");

    header("Location: pengajuan.php");
}


/* =======================
   AKSI TOLAK
======================= */
if(isset($_GET['tolak'])){
    $id = intval($_GET['tolak']);

    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pengajuan WHERE id=$id"));
    if(!$p){
        echo "<script>alert('Pengajuan tidak ditemukan.');window.location.href='pengajuan.php';</script>";
        exit;
    }

    $c = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM calon WHERE id={$p['calon_id']}"));

    mysqli_query($conn,"UPDATE pengajuan SET status='ditolak' WHERE id=$id");

    if($c && !empty($c['akun_id'])){
        mysqli_query($conn,"INSERT INTO notifikasi(user_id,pesan) 
            VALUES('{$c['akun_id']}','Pengajuan kamar kamu ditolak')
        ");
    }

    header("Location: pengajuan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengajuan Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="admin-modern.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0b0f19; color: #f8fafc; }
        .table { color: #94a3b8; }
        .table thead th { background: linear-gradient(135deg, #1f2937, #111827); color: #f8fafc; border-color: rgba(255,255,255,0.08); }
        .table tbody td { border-color: rgba(255,255,255,0.06); vertical-align: middle; }
        .table tbody tr:hover { background: rgba(6, 182, 212, 0.05); color: #f8fafc; }
        .card { background: #1f2937; border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; }
        .btn-success { background: linear-gradient(135deg, #10b981, #059669); border: none; }
        .btn-danger { background: linear-gradient(135deg, #f43f5e, #e11d48); border: none; }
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

            <h3 class="mb-4" style="color: #f8fafc;">Kelola Pengajuan Kamar</h3>

            <div class="card shadow">
                <div class="card-body">

                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>No HP</th>
                                <th>Kamar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php
                        $no = 1;
                        $data = mysqli_query($conn,"
                            SELECT p.*, c.nama, c.no_hp, k.no_kamar 
                            FROM pengajuan p
                            JOIN calon c ON p.calon_id = c.id
                            JOIN kamar k ON p.kamar_id = k.id
                        ");

                        while($d = mysqli_fetch_array($data)){
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td style="color: #06b6d4;"><?php echo $d['nama']; ?></td>
                                <td><?php echo $d['no_hp']; ?></td>
                                <td style="color: #06b6d4;">Kamar <?php echo $d['no_kamar']; ?></td>
                                <td>
                                    <span class="badge rounded-pill" style="
                                        <?php 
                                        if($d['status']=='menunggu') echo 'background: rgba(245,158,11,0.2); color: #fbbf24;';
                                        elseif($d['status']=='diterima') echo 'background: rgba(16,185,129,0.2); color: #34d399;';
                                        else echo 'background: rgba(244,63,94,0.2); color: #fb7185;';
                                        ?>">
                                        <?php echo $d['status']; ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if($d['status']=='menunggu'){ ?>
                                        <a href="?terima=<?php echo $d['id']; ?>" 
                                           class="btn btn-success btn-sm"
                                           onclick="return confirm('Terima pengajuan ini?')">
                                           <i class="fas fa-check me-1"></i> Terima
                                        </a>

                                        <a href="?tolak=<?php echo $d['id']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Tolak pengajuan ini?')">
                                           <i class="fas fa-times me-1"></i> Tolak
                                        </a>
                                    <?php } else {
                                        echo '<span style="color: var(--text-muted);">-</span>';
                                    } ?>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>

                    </table>

                </div>

        </div>
</div>

</body>
</html>
