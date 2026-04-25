<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'penghuni') {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/database.php';

// Ambil data penghuni berdasarkan session
$penghuni = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT p.id as penghuni_id, p.nama, k.harga 
    FROM penghuni p
    JOIN kamar k ON p.kamar_id = k.id
    WHERE p.akun_id = '{$_SESSION['id']}'
"));

if (isset($_POST['bayar'])) {
    $jumlah = intval($_POST['jumlah']);
    if ($penghuni && $jumlah > 0) {
        $penghuni_id = $penghuni['penghuni_id'];
        $result = mysqli_query($conn, "INSERT INTO pembayaran (penghuni_id, jumlah, status, tanggal) VALUES ('$penghuni_id', '$jumlah', 'pending', NOW())");
        if ($result) {
            $success = true;
        } else {
            $error = "Gagal menyimpan pembayaran: " . mysqli_error($conn);
        }
    } else {
        $error = "Data tidak valid atau penghuni tidak ditemukan.";
    }
}

$title = 'Pembayaran - Penghuni';
?>
<?php include '../components/head.php'; ?>
<body>
<?php include '../components/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 animate-fade-in-up">
            <div class="modern-card p-5">
                <div class="text-center mb-4">
                    <div class="rounded-4 d-inline-flex p-3 mb-3" style="background: rgba(16, 185, 129, 0.15);">
                        <i class="fas fa-credit-card fa-2x" style="color: #10b981;"></i>
                    </div>
                    <h3 class="fw-bold" style="color: var(--text-primary);">Pembayaran Tagihan</h3>
                    <p style="color: var(--text-muted);">Isi form berikut untuk melakukan pembayaran</p>
                </div>

                <?php if (isset($success)): ?>
                <div class="alert alert-success rounded-3 d-flex align-items-center mb-4">
                    <i class="fas fa-check-circle me-2"></i> Pembayaran berhasil dikirim! Menunggu konfirmasi admin.
                </div>
                <?php elseif (isset($error)): ?>
                <div class="alert alert-danger rounded-3 d-flex align-items-center mb-4">
                    <i class="fas fa-times-circle me-2"></i> <?php echo $error; ?>
                </div>
                <?php endif; ?>

                <?php if ($penghuni): ?>
                <div class="rounded-3 p-3 mb-4" style="background: rgba(31, 41, 55, 0.5); border: 1px solid var(--border-subtle);">
                    <p class="mb-1 small" style="color: var(--text-muted);">Nama Penghuni</p>
                    <p class="fw-bold mb-2" style="color: var(--text-primary);"><?php echo htmlspecialchars($penghuni['nama']); ?></p>
                    <p class="mb-1 small" style="color: var(--text-muted);">Harga Kamar / Bulan</p>
                    <p class="fw-bold mb-0" style="color: #34d399;">Rp <?php echo number_format($penghuni['harga']); ?></p>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-medium" style="color: var(--text-secondary);">Jumlah Pembayaran</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: rgba(17,24,39,0.8); border: 1px solid #334155; color: var(--text-muted);">Rp</span>
                            <input type="number" name="jumlah" class="form-control form-control-modern" placeholder="500000" value="<?php echo $penghuni['harga']; ?>" required>
                        </div>
                    <button type="submit" name="bayar" class="btn btn-gradient-success w-100 py-2">
                        <i class="fas fa-paper-plane me-2"></i> Kirim Pembayaran
                    </button>
                </form>
                <?php else: ?>
                <div class="alert alert-warning rounded-3">
                    <i class="fas fa-exclamation-triangle me-2"></i> Data penghuni tidak ditemukan. Silakan hubungi admin.
                </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <a href="dashboard_user.php" class="btn btn-link" style="color: var(--text-muted);">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
        </div>
</div>

<?php include '../components/footer.php'; ?>
</body>
</html>
