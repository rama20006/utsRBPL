<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'penghuni') {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/database.php';

// Ambil data penghuni
$penghuni = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT p.id, p.nama, k.no_kamar, p.tanggal_masuk, p.tanggal_keluar
    FROM penghuni p
    JOIN kamar k ON p.kamar_id = k.id
    WHERE p.akun_id = '{$_SESSION['id']}'
"));

if (isset($_POST['k'])) {
    $user_id = $_SESSION['id'];
    $nama = $penghuni ? $penghuni['nama'] : 'Penghuni';
    $pesan = "Pengajuan perpanjangan kontrak dari $nama (Kamar " . ($penghuni ? $penghuni['no_kamar'] : '-') . ")";
    mysqli_query($conn, "INSERT INTO notifikasi (pesan, user_id) VALUES ('$pesan', '$user_id')");
    $success = true;
}

$title = 'Kontrak - Penghuni';
?>
<?php include '../components/head.php'; ?>
<body>
<?php include '../components/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 animate-fade-in-up">
            <div class="modern-card p-5">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-inline-flex p-3 mb-3">
                        <i class="fas fa-file-contract fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">Perpanjang Kontrak</h3>
                    <p class="text-muted mb-0">Ajukan perpanjangan kontrak kost Anda</p>
                </div>

                <?php if (isset($success)): ?>
                <div class="alert alert-success rounded-3 d-flex align-items-center mb-4">
                    <i class="fas fa-check-circle me-2"></i> Pengajuan perpanjangan kontrak berhasil dikirim!
                </div>
                <?php endif; ?>

                <?php if ($penghuni): ?>
                <div class="bg-light rounded-3 p-4 mb-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-user text-primary me-2"></i>Data Penghuni</h6>
                    <p class="mb-1 small"><span class="text-muted">Nama:</span> <span class="fw-medium"><?php echo htmlspecialchars($penghuni['nama']); ?></span></p>
                    <p class="mb-1 small"><span class="text-muted">Kamar:</span> <span class="fw-medium"><?php echo $penghuni['no_kamar']; ?></span></p>
                    <p class="mb-1 small"><span class="text-muted">Tanggal Masuk:</span> <span class="fw-medium"><?php echo date('d M Y', strtotime($penghuni['tanggal_masuk'])); ?></span></p>
                    <?php if ($penghuni['tanggal_keluar']): ?>
                    <p class="mb-0 small"><span class="text-muted">Tanggal Keluar:</span> <span class="fw-medium"><?php echo date('d M Y', strtotime($penghuni['tanggal_keluar'])); ?></span></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <div class="bg-light rounded-3 p-4 mb-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-info-circle text-primary me-2"></i>Ketentuan Perpanjangan</h6>
                    <ul class="text-muted mb-0 small">
                        <li>Kontrak akan diperpanjang selama 1 bulan</li>
                        <li>Pembayaran harus dilunasi sebelum tanggal jatuh tempo</li>
                        <li>Admin akan mengkonfirmasi pengajuan Anda</li>
                    </ul>
                </div>

                <form method="POST">
                    <button type="submit" name="k" class="btn btn-gradient-primary w-100 py-3" <?php echo !$penghuni ? 'disabled' : ''; ?>>
                        <i class="fas fa-paper-plane me-2"></i> Ajukan Perpanjangan
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="dashboard_user.php" class="btn btn-link text-muted">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>
</body>
</html>

