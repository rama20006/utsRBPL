<?php
session_start();
include '../config/database.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Ambil data calon berdasarkan akun_id session
$calon = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM calon WHERE akun_id = '{$_SESSION['id']}'"));

// Jika belum ada data calon (seharusnya sudah ada saat register), buat record
if (!$calon) {
    header('Location: ../index.php');
    exit;
}

$calon_id = $calon['id'];

// Proses pengajuan
if (isset($_POST['kirim'])) {
    if ($id > 0) {
        // Cek apakah sudah pernah mengajukan kamar ini
        $cekDuplikat = mysqli_query($conn, "SELECT * FROM pengajuan WHERE calon_id = '$calon_id' AND kamar_id = '$id' AND status = 'menunggu'");
        if (mysqli_num_rows($cekDuplikat) > 0) {
            $error = 'Anda sudah mengajukan kamar ini dan masih menunggu konfirmasi admin.';
        } else {
            $result = mysqli_query($conn, "INSERT INTO pengajuan (calon_id, kamar_id, status) VALUES ('$calon_id', '$id', 'menunggu')");
            if ($result) {
                $success = true;
            } else {
                $error = 'Gagal mengajukan: ' . mysqli_error($conn);
            }
        }
    } else {
        $error = 'Kamar tidak valid.';
    }
}

$kamar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kamar WHERE id=$id"));

$title = 'Ajukan Sewa - Sistem Kost';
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
                        <i class="fas fa-file-signature fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">Ajukan Sewa Kamar</h3>
                    <p class="text-muted mb-0">Konfirmasi data Anda untuk mengajukan sewa kamar</p>
                </div>

                <?php if(isset($success)): ?>
                <div class="alert alert-success rounded-3 d-flex align-items-center mb-4">
                    <i class="fas fa-check-circle me-2"></i> Pengajuan berhasil dikirim! Admin akan segera memproses.
                </div>
                <div class="text-center">
                    <a href="../index.php" class="btn btn-gradient-primary">
                        <i class="fas fa-home me-2"></i> Kembali ke Beranda
                    </a>
                </div>
                <?php elseif(isset($error)): ?>
                <div class="alert alert-danger rounded-3 d-flex align-items-center mb-4">
                    <i class="fas fa-times-circle me-2"></i> <?php echo $error; ?>
                </div>
                <?php endif; ?>

                <?php if(!isset($success) && $kamar): ?>
                <div class="bg-light rounded-3 p-3 mb-4 text-center">
                    <strong>Kamar <?php echo htmlspecialchars($kamar['no_kamar']); ?></strong><br>
                    Harga: Rp <?php echo number_format($kamar['harga']); ?>/bulan
                </div>

                <div class="bg-light rounded-3 p-3 mb-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-user text-primary me-2"></i>Data Calon Penghuni</h6>
                    <p class="mb-1 small"><span class="text-muted">Nama:</span> <span class="fw-medium"><?php echo htmlspecialchars($calon['nama']); ?></span></p>
                    <p class="mb-0 small"><span class="text-muted">No HP:</span> <span class="fw-medium"><?php echo htmlspecialchars($calon['no_hp']); ?></span></p>
                </div>

                <form method="POST">
                    <button name="kirim" class="btn btn-gradient-primary w-100 py-3">
                        <i class="fas fa-paper-plane me-2"></i> Ajukan Sewa Sekarang
                    </button>
                </form>
                <?php elseif(!$kamar): ?>
                <div class="alert alert-warning">Kamar tidak ditemukan.</div>
                <?php endif; ?>

                <?php if(!isset($success)): ?>
                <div class="text-center mt-3">
                    <a href="../index.php" class="btn btn-link text-muted">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>
</body>
</html>

