<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'penghuni') {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/database.php';

$q = mysqli_query($conn, "
    SELECT p.*, k.no_kamar, k.harga 
    FROM penghuni p
    JOIN kamar k ON p.kamar_id = k.id
    WHERE p.akun_id = '{$_SESSION['id']}'
");

$d = mysqli_fetch_assoc($q);

$title = 'Dashboard Penghuni - Sistem Kost';
?>
<?php include '../components/head.php'; ?>
<body>
<?php include '../components/navbar.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Profile Card -->
        <div class="col-lg-4 animate-fade-in-up">
            <div class="modern-card p-4 text-center">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px; background: linear-gradient(135deg, rgba(6,182,212,0.2), rgba(139,92,246,0.2)); border: 2px solid rgba(6,182,212,0.3);">
                    <i class="fas fa-user fa-2x" style="color: #06b6d4;"></i>
                </div>
                <h4 class="fw-bold mb-1" style="color: var(--text-primary);"><?php echo $d ? htmlspecialchars($d['nama']) : 'Penghuni'; ?></h4>
                <p style="color: var(--text-muted);"><i class="fas fa-bed me-1" style="color: #8b5cf6;"></i> Kamar <?php echo $d ? $d['no_kamar'] : '-'; ?></p>
                <?php if($d): ?>
                <div class="rounded-3 p-3 text-start small" style="background: rgba(31, 41, 55, 0.5); border: 1px solid var(--border-subtle);">
                    <p class="mb-1"><i class="fas fa-phone me-2" style="color: #06b6d4;"></i><?php echo htmlspecialchars($d['no_hp']); ?></p>
                    <p class="mb-1"><i class="fas fa-calendar me-2" style="color: #06b6d4;"></i>Masuk: <?php echo date('d M Y', strtotime($d['tanggal_masuk'])); ?></p>
                    <p class="mb-0"><i class="fas fa-tag me-2" style="color: #06b6d4;"></i>Harga: Rp <?php echo number_format($d['harga']); ?>/bln</p>
                </div>
                <?php endif; ?>
                <a href="../auth/logout.php" class="btn w-100 mt-3 rounded-pill" style="border: 1px solid rgba(244, 63, 94, 0.5); color: #f43f5e; background: rgba(244, 63, 94, 0.1);" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>
        </div>

        <!-- Menu Cards -->
        <div class="col-lg-8">
            <div class="row g-4">
                <div class="col-md-6 animate-fade-in-up delay-1">
                    <a href="tagihan.php" class="text-decoration-none">
                        <div class="modern-card p-4 h-100 d-flex flex-column justify-content-center text-center">
                            <div class="rounded-3 d-inline-flex p-3 mb-3 mx-auto" style="background: rgba(245, 158, 11, 0.15);">
                                <i class="fas fa-file-invoice fa-2x" style="color: #f59e0b;"></i>
                            </div>
                            <h5 class="fw-bold" style="color: var(--text-primary);">Tagihan Saya</h5>
                            <p class="small mb-0" style="color: var(--text-muted);">Lihat riwayat pembayaran dan status tagihan</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 animate-fade-in-up delay-1">
                    <a href="bayar.php" class="text-decoration-none">
                        <div class="modern-card p-4 h-100 d-flex flex-column justify-content-center text-center">
                            <div class="rounded-3 d-inline-flex p-3 mb-3 mx-auto" style="background: rgba(16, 185, 129, 0.15);">
                                <i class="fas fa-credit-card fa-2x" style="color: #10b981;"></i>
                            </div>
                            <h5 class="fw-bold" style="color: var(--text-primary);">Bayar Tagihan</h5>
                            <p class="small mb-0" style="color: var(--text-muted);">Lakukan pembayaran tagihan kost bulanan</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 animate-fade-in-up delay-2">
                    <a href="kontrak.php" class="text-decoration-none">
                        <div class="modern-card p-4 h-100 d-flex flex-column justify-content-center text-center">
                            <div class="rounded-3 d-inline-flex p-3 mb-3 mx-auto" style="background: rgba(6, 182, 212, 0.15);">
                                <i class="fas fa-file-contract fa-2x" style="color: #06b6d4;"></i>
                            </div>
                            <h5 class="fw-bold" style="color: var(--text-primary);">Perpanjang Kontrak</h5>
                            <p class="small mb-0" style="color: var(--text-muted);">Ajukan perpanjangan kontrak kost Anda</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 animate-fade-in-up delay-2">
                    <a href="notifikasi.php" class="text-decoration-none">
                        <div class="modern-card p-4 h-100 d-flex flex-column justify-content-center text-center">
                            <div class="rounded-3 d-inline-flex p-3 mb-3 mx-auto" style="background: rgba(139, 92, 246, 0.15);">
                                <i class="fas fa-bell fa-2x" style="color: #8b5cf6;"></i>
                            </div>
                            <h5 class="fw-bold" style="color: var(--text-primary);">Notifikasi</h5>
                            <p class="small mb-0" style="color: var(--text-muted);">Lihat pemberitahuan dan informasi terbaru</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>
</body>
</html>

