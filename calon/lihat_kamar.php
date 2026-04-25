<?php
session_start();
include '../config/database.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}

$title = 'Lihat Kamar - Sistem Kost';
?>
<?php include '../components/head.php'; ?>
<body>
<?php include '../components/navbar.php'; ?>

<!-- Hero mini -->
<section class="hero-gradient text-white py-4">
    <div class="container text-center position-relative">
        <h3 class="fw-bold mb-1">Daftar Kamar Tersedia</h3>
        <p class="mb-0 opacity-75">Pilih kamar yang sesuai dengan kebutuhan Anda</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <?php
        $data = mysqli_query($conn,"SELECT * FROM kamar WHERE status='kosong'");
        if(mysqli_num_rows($data) > 0):
            while($d = mysqli_fetch_array($data)):
        ?>
        <div class="col-md-4 animate-fade-in-up">
            <div class="modern-card h-100">
                <div class="position-relative">
                    <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-bed fa-4x text-primary opacity-50"></i>
                    </div>
                    <span class="badge bg-success position-absolute top-0 end-0 m-3 rounded-pill">Tersedia</span>
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0">Kamar <?php echo $d['no_kamar']; ?></h5>
                        <span class="text-primary fw-bold">Rp <?php echo number_format($d['harga']); ?>/bln</span>
                    </div>
                    <p class="text-muted small mb-3">
                        <i class="fas fa-map-marker-alt me-1"></i> Lokasi strategis &nbsp;|&nbsp; <i class="fas fa-wifi me-1"></i> WiFi
                    </p>
                    <a href="ajukan.php?id=<?php echo $d['id']; ?>" class="btn btn-gradient-primary w-100">
                        <i class="fas fa-paper-plane me-2"></i>Ajukan Sewa
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <div class="col-12 text-center py-5">
            <div class="modern-card p-5">
                <i class="fas fa-bed fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada kamar tersedia</h5>
                <p class="text-muted">Silakan kembali lagi nanti.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../components/footer.php'; ?>
</body>
</html>

