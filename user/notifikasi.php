<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'penghuni') {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/database.php';

$title = 'Notifikasi - Penghuni';
?>
<?php include '../components/head.php'; ?>
<body>
<?php include '../components/navbar.php'; ?>

<div class="container py-5">
    <div class="text-center mb-5 animate-fade-in-up">
        <h2 class="fw-bold">Notifikasi</h2>
        <p class="text-muted">Pemberitahuan dan informasi untuk Anda</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8 animate-fade-in-up delay-1">
            <div class="list-group list-group-modern">
                <?php
                $data = mysqli_query($conn, "SELECT * FROM notifikasi WHERE user_id = '{$_SESSION['id']}' OR user_id IS NULL ORDER BY id DESC");
                if (mysqli_num_rows($data) > 0):
                    while ($d = mysqli_fetch_array($data)):
                ?>
                <div class="list-group-item d-flex align-items-start p-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3">
                        <i class="fas fa-bell fa-lg"></i>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-medium"><?php echo htmlspecialchars($d['pesan']); ?></p>
                        <small class="text-muted"><i class="far fa-clock me-1"></i> <?php echo date('d M Y H:i', strtotime($d['tanggal'] ?? 'now')); ?></small>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="list-group-item text-center p-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada notifikasi</h5>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="dashboard_user.php" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<?php include '../components/footer.php'; ?>
</body>
</html>

