<?php
session_start();
$title = 'Login - Sistem Kost';
?>
<?php include '../components/head.php'; ?>
<body style="background: linear-gradient(135deg, #0b0f19 0%, #111827 50%, #1e1b4b 100%); min-height: 100vh; display: flex; align-items: center;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="animate-fade-in-up">
                <!-- Card -->
                <div class="modern-card p-5">
                    <div class="text-center mb-4">
                        <div class="rounded-4 d-inline-flex p-3 mb-3" style="background: rgba(6, 182, 212, 0.15);">
                            <i class="fas fa-user-circle fa-2x" style="color: #06b6d4;"></i>
                        </div>
                        <h3 class="fw-bold" style="color: var(--text-primary);">Selamat Datang Kembali</h3>
                        <p style="color: var(--text-muted);">Silakan login untuk melanjutkan</p>
                    </div>
                    
                    <form method="POST" action="proses_login.php">
                        <div class="mb-3">
                            <label class="form-label fw-medium" style="color: var(--text-secondary);">Username</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0 rounded-start-3">
                                    <i class="fas fa-user text-muted"></i>
                                </span>
                                <input type="text" name="username" class="form-control form-control-modern border-start-0 rounded-end-3" placeholder="Masukkan username" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-medium" style="color: var(--text-secondary);">Password</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0 rounded-start-3">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" class="form-control form-control-modern border-start-0 rounded-end-3" placeholder="Masukkan password" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-gradient-primary w-100 py-3 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i> Login
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p style="color: var(--text-muted);">Belum punya akun? <a href="register.php" class="text-decoration-none fw-bold" style="color: #06b6d4;">Daftar di sini</a></p>
                        <a href="../index.php" class="btn btn-link mt-2" style="color: var(--text-muted);">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
                
                <p class="text-center mt-4 small" style="color: var(--text-muted);">
                    <i class="fas fa-building me-1" style="color: #06b6d4;"></i> Sistem Informasi Kost &copy; <?php echo date('Y'); ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

