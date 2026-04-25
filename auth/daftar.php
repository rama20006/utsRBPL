<?php
// Redirect ke halaman register utama
header("Location: register.php");
exit;
?>
<body style="background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%); min-height: 100vh; display: flex; align-items: center;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="animate-fade-in-up">
                <div class="modern-card p-5">
                    <div class="text-center mb-4">
                        <div class="bg-success bg-opacity-10 text-success rounded-4 d-inline-flex p-3 mb-3">
                            <i class="fas fa-user-plus fa-2x"></i>
                        </div>
                        <h3 class="fw-bold">Daftar Akun</h3>
                        <p class="text-muted mb-0">Buat akun baru untuk mulai menggunakan sistem</p>
                    </div>
                    
                    <form method="POST" action="proses_daftar.php">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fas fa-at text-muted"></i></span>
                                <input type="text" name="username" class="form-control form-control-modern border-start-0 rounded-end-3" placeholder="Pilih username" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control form-control-modern border-start-0 rounded-end-3" placeholder="Buat password" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-medium">Role</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fas fa-user-tag text-muted"></i></span>
                                <select name="role" class="form-control form-control-modern border-start-0 rounded-end-3" required>
                                    <option value="penghuni">Penghuni</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-gradient-success w-100 py-3 mb-3">
                            <i class="fas fa-user-plus me-2"></i> Daftar
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p class="text-muted mb-0">Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold text-primary">Login di sini</a></p>
                        <a href="../index.php" class="btn btn-link text-muted mt-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
                
                <p class="text-center text-muted mt-4 small">
                    <i class="fas fa-building me-1"></i> Sistem Informasi Kost &copy; <?php echo date('Y'); ?>
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
