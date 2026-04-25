<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// ambil data statistik
$total_kamar = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM kamar"))['total'];
$kamar_kosong = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM kamar WHERE status='kosong'"))['total'];
$penghuni = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM penghuni"))['total'];
$pengajuan = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM pengajuan WHERE status='menunggu'"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="admin-modern.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0b0f19; color: #f8fafc; }
        .stat-card { border-radius: 20px; padding: 28px; color: white; position: relative; overflow: hidden; border: 1px solid rgba(255,255,255,0.08); }
        .stat-card::before { content: ''; position: absolute; top: -50%; right: -50%; width: 200px; height: 200px; border-radius: 50%; background: rgba(255,255,255,0.08); }
        .stat-card-icon { font-size: 2.5rem; opacity: 0.9; margin-bottom: 16px; }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4>Kost Admin</h4>
            <hr>

            <a href="#">Dashboard</a>
            <a href="kamar.php">Kamar</a>
            <a href="pengajuan.php">Pengajuan</a>
            <a href="laporan.php">Laporan</a>

            <hr>
            <a href="../auth/logout.php">Logout</a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-4" style="background: #0b0f19;">

            <h3 class="mb-4" style="color: #f8fafc;">Dashboard</h3>

            <div class="row g-4">

                <!-- TOTAL KAMAR -->
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                        <div class="stat-card-icon"><i class="fas fa-building"></i></div>
                        <h5>Total Kamar</h5>
                        <h2><?php echo $total_kamar; ?></h2>
                    </div>
                </div>

                <!-- KAMAR KOSONG -->
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                        <div class="stat-card-icon"><i class="fas fa-door-open"></i></div>
                        <h5>Kamar Kosong</h5>
                        <h2><?php echo $kamar_kosong; ?></h2>
                    </div>
                </div>

                <!-- PENGHUNI -->
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <div class="stat-card-icon"><i class="fas fa-users"></i></div>
                        <h5>Penghuni</h5>
                        <h2><?php echo $penghuni; ?></h2>
                    </div>
                </div>

                <!-- PENGAJUAN -->
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #f43f5e, #e11d48);">
                        <div class="stat-card-icon"><i class="fas fa-clipboard-list"></i></div>
                        <h5>Pengajuan</h5>
                        <h2><?php echo $pengajuan; ?></h2>
                    </div>
                </div>

            </div>

            <!-- INFO TAMBAHAN -->
            <div class="card mt-4 shadow" style="background: #1f2937; border: 1px solid rgba(255,255,255,0.08); border-radius: 16px;">
                <div class="card-body">
                    <h5 style="color: #f8fafc;">Selamat Datang Admin <span style="color: #06b6d4;">👋</span></h5>
                    <p style="color: #94a3b8;">
                        Gunakan menu di samping untuk mengelola kamar, pengajuan, dan laporan sistem kost.
                    </p>
                </div>
            </div>

        </div>

    </div>
</div>

</body>
</html>

