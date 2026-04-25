<?php
session_start();
include '../config/database.php';

$success = false;
$error = '';

if(isset($_POST['daftar'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $hp = mysqli_real_escape_string($conn, $_POST['hp']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $cek = mysqli_query($conn,"SELECT * FROM akun WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        $error = 'Username sudah digunakan. Silakan pilih username lain.';
    }else{
        mysqli_query($conn,"INSERT INTO akun VALUES(NULL,'$username','$password','calon')");
        $id_akun = mysqli_insert_id($conn);
        mysqli_query($conn,"INSERT INTO calon VALUES(NULL,'$id_akun','$nama','$hp')");
        $success = true;

        // Auto-login setelah daftar
        $_SESSION['login'] = true;
        $_SESSION['id'] = $id_akun;
        $_SESSION['role'] = 'calon';
        header("Location: ../index.php");
        exit;
    }
}

$title = 'Daftar Akun - Sistem Kost';
?>
<?php include '../components/head.php'; ?>
<body style="background: linear-gradient(135deg, #0b0f19 0%, #111827 50%, #1e1b4b 100%); min-height: 100vh; display: flex; align-items: center;">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="animate-fade-in-up">
                <div class="modern-card p-5">
                    <div class="text-center mb-4">
                        <div class="rounded-4 d-inline-flex p-3 mb-3" style="background: rgba(16, 185, 129, 0.15);">
                            <i class="fas fa-user-plus fa-2x" style="color: #10b981;"></i>
                        </div>
                        <h3 class="fw-bold" style="color: var(--text-primary);">Buat Akun Baru</h3>
                        <p style="color: var(--text-muted);">Isi data diri Anda untuk mendaftar</p>
                    </div>
                    
                    <?php if($error): ?>
                    <div class="alert alert-danger rounded-3 d-flex align-items-center">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($success): ?>
                    <div class="alert alert-success rounded-3 d-flex align-items-center">
                        <i class="fas fa-check-circle me-2"></i> Pendaftaran berhasil! Mengalihkan...
                    </div>
                    <?php else: ?>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium" style="color: var(--text-secondary);">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 rounded-start-3"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="nama" class="form-control form-control-modern border-start-0 rounded-end-3" placeholder="Nama Anda" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium" style="color: var(--text-secondary);">No HP</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 rounded-start-3"><i class="fas fa-phone text-muted"></i></span>
                                    <input type="text" name="hp" class="form-control form-control-modern border-start-0 rounded-end-3" placeholder="08xxxxxxxxxx" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium" style="color: var(--text-secondary);">Username</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0 rounded-start-3"><i class="fas fa-at text-muted"></i></span>
                                <input type="text" name="username" class="form-control form-control-modern border-start-0 rounded-end-3" placeholder="Pilih username" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-medium" style="color: var(--text-secondary);">Password</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0 rounded-start-3"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control form-control-modern border-start-0 rounded-end-3" placeholder="Buat password" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="daftar" class="btn btn-gradient-success w-100 py-3 mb-3">
                            <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p style="color: var(--text-muted);">Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold" style="color: #06b6d4;">Login di sini</a></p>
                        <a href="../index.php" class="btn btn-link mt-2" style="color: var(--text-muted);">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                
                <p class="text-center mt-4 small" style="color: var(--text-muted);">
                    <i class="fas fa-building me-1" style="color: #06b6d4;"></i> Sistem Informasi Kost &copy; <?php echo date('Y'); ?>
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

