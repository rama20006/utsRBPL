<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'penghuni') {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/database.php';

$title = 'Tagihan - Penghuni';
?>
<?php include '../components/head.php'; ?>
<body>
<?php include '../components/navbar.php'; ?>

<div class="container py-5">
    <div class="text-center mb-5 animate-fade-in-up">
        <h2 class="fw-bold">Riwayat Tagihan</h2>
        <p class="text-muted">Daftar tagihan dan status pembayaran Anda</p>
    </div>

    <div class="card border-0 rounded-4 shadow-sm overflow-hidden animate-fade-in-up delay-1">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold">#</th>
                        <th class="fw-semibold">Jumlah</th>
                        <th class="fw-semibold">Tanggal</th>
                        <th class="fw-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = mysqli_query($conn, "
                        SELECT pb.* 
                        FROM pembayaran pb
                        JOIN penghuni p ON pb.penghuni_id = p.id
                        WHERE p.akun_id = '{$_SESSION['id']}'
                        ORDER BY pb.id DESC
                    ");
                    $no = 1;
                    if (mysqli_num_rows($data) > 0):
                        while ($d = mysqli_fetch_array($data)):
                            $statusBadge = ($d['status']=='lunas')
                                ? '<span class="badge bg-success badge-modern"><i class="fas fa-check me-1"></i>Lunas</span>'
                                : '<span class="badge bg-warning badge-modern text-dark"><i class="fas fa-clock me-1"></i>Pending</span>';
                    ?>
                    <tr>
                        <td class="text-muted"><?php echo $no++; ?></td>
                        <td class="fw-semibold">Rp <?php echo number_format($d['jumlah']); ?></td>
                        <td><i class="far fa-calendar text-muted me-1"></i><?php echo $d['tanggal'] ? date('d M Y', strtotime($d['tanggal'])) : '-'; ?></td>
                        <td><?php echo $statusBadge; ?></td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            Belum ada riwayat pembayaran
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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

