<?php
session_start();
include 'config/database.php';
$title = 'Sistem Kost - Temukan Kamar Ideal Anda';
// Cek apakah sudah login
if (!isset($_SESSION['login'])) {
    header('Location: auth/login.php');
    exit;
}
// Sinkronisasi session role dengan database
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];
    $q = mysqli_query($conn, "SELECT role FROM akun WHERE id='$id'");
    if ($q && $row = mysqli_fetch_assoc($q)) {
        $_SESSION['role'] = $row['role'];
    }
}
// Jika sudah login dan role penghuni, redirect ke dashboard penghuni
if (isset($_SESSION['role']) && $_SESSION['role'] == 'penghuni') {
    header('Location: user/dashboard_user.php');
    exit;
}
?>
<?php include 'components/head.php'; ?>
<body>
<?php include 'components/navbar.php'; ?>

<!-- HERO SECTION -->
<section class="hero-gradient text-white py-5 py-lg-7" style="padding: 120px 0 100px;">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7 animate-fade-in-up">
                <span class="badge px-3 py-2 mb-3 rounded-pill fw-semibold" style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); color: #fff;">
                    <i class="fas fa-star me-1" style="color: #fbbf24;"></i> Sistem Terbaik untuk Kost Anda
                </span>
                <h1 class="display-4 fw-bold mb-4" style="letter-spacing: -1px;">Temukan Kamar Kost <br>dengan <span style="color: #22d3ee;">Mudah</span></h1>
                <p class="lead mb-4" style="color: rgba(255,255,255,0.8);">Sistem Informasi Kost modern untuk membantu pencarian dan pengelolaan kamar. Nyaman, terjangkau, dan terpercaya.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#kamar" class="btn btn-lg rounded-pill px-4 fw-semibold shadow" style="background: rgba(255,255,255,0.95); color: #0f172a;">
                        <i class="fas fa-search me-2 text-primary"></i> Lihat Kamar
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center animate-fade-in-up delay-2">
                <div class="position-relative animate-float">
                    <div class="rounded-4 p-4 shadow-lg" style="background: var(--bg-glass); backdrop-filter: blur(20px); border: 1px solid var(--border-subtle); transform: rotate(-3deg);">
                        <div class="rounded-3 p-4 text-center" style="background: linear-gradient(135deg, rgba(6,182,212,0.2), rgba(139,92,246,0.2)); border: 1px solid rgba(6,182,212,0.3);">
                            <i class="fas fa-building fa-4x mb-3" style="color: #06b6d4;"></i>
                            <h4 class="fw-bold">100+ Kamar</h4>
                            <p class="mb-0" style="color: var(--text-secondary);">Tersedia untuk Anda</p>
                        </div>
                    </div>
                    <div class="rounded-4 p-3 shadow position-absolute" style="bottom: -20px; right: 20px; transform: rotate(5deg); background: var(--bg-glass); backdrop-filter: blur(20px); border: 1px solid var(--border-subtle);">
                        <div class="d-flex align-items-center gap-2" style="color: #fbbf24;">
                            <i class="fas fa-shield-alt fa-2x"></i>
                            <div>
                                <small class="d-block fw-bold">Aman</small>
                                <small style="color: var(--text-muted);">Terpercaya</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FITUR -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: var(--text-primary);">Mengapa Memilih Kami?</h2>
            <p style="color: var(--text-muted);">Fitur unggulan yang kami sediakan untuk kenyamanan Anda</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 animate-fade-in-up">
                <div class="modern-card p-4 text-center h-100">
                    <div class="rounded-4 d-inline-flex p-3 mb-3" style="background: rgba(6, 182, 212, 0.15);">
                        <i class="fas fa-bed fa-2x" style="color: #06b6d4;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--text-primary);">Lihat Kamar</h5>
                    <p style="color: var(--text-muted);">Melihat daftar kamar yang tersedia lengkap dengan harga dan fasilitas terbaik.</p>
                </div>
            </div>
            <div class="col-md-4 animate-fade-in-up delay-1">
                <div class="modern-card p-4 text-center h-100">
                    <div class="rounded-4 d-inline-flex p-3 mb-3" style="background: rgba(16, 185, 129, 0.15);">
                        <i class="fas fa-file-signature fa-2x" style="color: #10b981;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--text-primary);">Ajukan Sewa</h5>
                    <p style="color: var(--text-muted);">Ajukan permohonan sewa kamar secara online dengan proses yang mudah dan cepat.</p>
                </div>
            </div>
            <div class="col-md-4 animate-fade-in-up delay-2">
                <div class="modern-card p-4 text-center h-100">
                    <div class="rounded-4 d-inline-flex p-3 mb-3" style="background: rgba(245, 158, 11, 0.15);">
                        <i class="fas fa-credit-card fa-2x" style="color: #f59e0b;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: var(--text-primary);">Pembayaran</h5>
                    <p style="color: var(--text-muted);">Lakukan pembayaran dan cek status tagihan kapan saja dengan aman.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATUS PENGAJUAN CALON -->
<?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'calon'): ?>
<?php
$calonData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM calon WHERE akun_id = '{$_SESSION['id']}'"));
if ($calonData) {
    $pengajuanData = mysqli_query($conn, "
        SELECT p.*, k.no_kamar, k.harga 
        FROM pengajuan p
        JOIN kamar k ON p.kamar_id = k.id
        WHERE p.calon_id = '{$calonData['id']}'
        ORDER BY p.id DESC
    ");
}
?>
<?php if (isset($pengajuanData) && mysqli_num_rows($pengajuanData) > 0): ?>
<section class="py-4">
    <div class="container">
        <div class="modern-card p-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-clipboard-list me-2" style="color: #06b6d4;"></i>Status Pengajuan Anda</h5>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead style="background: rgba(31, 41, 55, 0.8);">
                        <tr>
                            <th style="color: var(--text-secondary);">Kamar</th>
                            <th style="color: var(--text-secondary);">Harga</th>
                            <th style="color: var(--text-secondary);">Status</th>
                            <th style="color: var(--text-secondary);">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = mysqli_fetch_array($pengajuanData)): ?>
                        <tr>
                            <td class="fw-semibold" style="color: var(--text-primary);">Kamar <?php echo $p['no_kamar']; ?></td>
                            <td style="color: #06b6d4;">Rp <?php echo number_format($p['harga']); ?></td>
                            <td>
                                <?php if ($p['status'] == 'menunggu'): ?>
                                    <span class="badge rounded-pill" style="background: rgba(245, 158, 11, 0.2); color: #fbbf24;">Menunggu</span>
                                <?php elseif ($p['status'] == 'diterima'): ?>
                                    <span class="badge rounded-pill" style="background: rgba(16, 185, 129, 0.2); color: #34d399;">Diterima</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill" style="background: rgba(244, 63, 94, 0.2); color: #fb7185;">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td style="color: var(--text-muted);"><?php echo date('d M Y H:i'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
<?php endif; ?>

<!-- DAFTAR KAMAR -->
<section class="py-5" id="kamar" style="background: rgba(17, 24, 39, 0.5);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 rounded-pill mb-2" style="background: rgba(6, 182, 212, 0.15); color: #06b6d4;">Kamar Tersedia</span>
            <h2 class="fw-bold" style="color: var(--text-primary);">Pilihan Kamar Terbaik</h2>
            <p style="color: var(--text-muted);">Kamar dengan fasilitas lengkap dan harga terjangkau</p>
        </div>
        <div class="row g-4">
            <?php
            $data = mysqli_query($conn,"SELECT * FROM kamar WHERE status='kosong'");
            if(mysqli_num_rows($data) > 0):
                while($d = mysqli_fetch_array($data)):
            ?>
            <div class="col-md-4 animate-fade-in-up">
                <div class="modern-card h-100">
                    <div class="position-relative">
                        <div class="d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, rgba(6,182,212,0.1), rgba(139,92,246,0.1));">
                            <i class="fas fa-bed fa-4x" style="color: rgba(6, 182, 212, 0.4);"></i>
                        </div>
                        <span class="badge position-absolute top-0 end-0 m-3 rounded-pill" style="background: rgba(16, 185, 129, 0.9); color: white;">Tersedia</span>
                    </div>
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0" style="color: var(--text-primary);">Kamar <?php echo $d['no_kamar']; ?></h5>
                            <span class="fw-bold" style="color: #06b6d4;">Rp <?php echo number_format($d['harga']); ?>/bln</span>
                        </div>
                        <p class="small mb-3" style="color: var(--text-muted);">
                            <i class="fas fa-map-marker-alt me-1"></i> Lokasi strategis &nbsp;|&nbsp; <i class="fas fa-wifi me-1"></i> WiFi
                        </p>
                        <a href="calon/ajukan.php?id=<?php echo $d['id']; ?>" class="btn btn-gradient-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Ajukan Sewa
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; else: ?>
            <div class="col-12 text-center py-5">
                <div class="modern-card p-5">
                    <i class="fas fa-bed fa-3x mb-3" style="color: var(--text-muted);"></i>
                    <h5 style="color: var(--text-muted);">Belum ada kamar tersedia</h5>
                    <p style="color: var(--text-muted);">Silakan kembali lagi nanti.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="py-5">
    <div class="container">
        <div class="modern-card p-5 text-center" style="background: var(--gradient-hero); border: 1px solid rgba(255,255,255,0.1);">
            <h3 class="fw-bold mb-3" style="color: #fff;">Belum punya akun?</h3>
            <p class="mb-4" style="color: rgba(255,255,255,0.85);">Daftar sekarang untuk mulai mengajukan sewa kamar dan nikmati kemudahan sistem kost modern.</p>
            <a href="auth/register.php" class="btn btn-lg rounded-pill px-5 fw-bold shadow" style="background: rgba(255,255,255,0.95); color: #0f172a;">
                <i class="fas fa-user-plus me-2 text-primary"></i> Daftar Sekarang
            </a>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>

