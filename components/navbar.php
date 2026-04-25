<?php
// Universal Navbar Component
// Adjust paths based on current directory depth
$basePath = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false || strpos($_SERVER['PHP_SELF'], '/calon/') !== false || strpos($_SERVER['PHP_SELF'], '/auth/') !== false) ? '../' : '';
?>
<nav class="navbar navbar-expand-lg navbar-modern sticky-top">
    <div class="container">
        <a class="navbar-brand fs-4" href="<?php echo $basePath; ?>index.php">
            <i class="fas fa-building me-2"></i>Sistem Kost
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border-color: rgba(255,255,255,0.2);">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if (isset($_SESSION['login']) && $_SESSION['login'] === true): ?>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link fw-medium" href="<?php echo $basePath; ?>admin/dashboard_admin.php"><i class="fas fa-tachometer-alt me-1" style="color: #06b6d4;"></i> Dashboard</a>
                        </li>
                    <?php elseif ($_SESSION['role'] == 'penghuni'): ?>
                        <li class="nav-item">
                            <a class="nav-link fw-medium" href="<?php echo $basePath; ?>user/dashboard_user.php"><i class="fas fa-tachometer-alt me-1" style="color: #06b6d4;"></i> Dashboard</a>
                        </li>
                    <?php elseif ($_SESSION['role'] == 'calon'): ?>
                        <li class="nav-item">
                            <a class="nav-link fw-medium" href="<?php echo $basePath; ?>index.php"><i class="fas fa-home me-1" style="color: #06b6d4;"></i> Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-medium" href="<?php echo $basePath; ?>calon/lihat_kamar.php"><i class="fas fa-bed me-1" style="color: #8b5cf6;"></i> Lihat Kamar</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item ms-2">
                        <a class="btn rounded-pill px-4" href="<?php echo $basePath; ?>auth/logout.php" style="border: 1px solid rgba(244, 63, 94, 0.5); color: #f43f5e; background: rgba(244, 63, 94, 0.1);">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="<?php echo $basePath; ?>index.php"><i class="fas fa-home me-1" style="color: #06b6d4;"></i> Beranda</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn rounded-pill px-4" href="<?php echo $basePath; ?>auth/login.php" style="border: 1px solid rgba(6, 182, 212, 0.5); color: #06b6d4; background: rgba(6, 182, 212, 0.1);">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-gradient-primary rounded-pill px-4" href="<?php echo $basePath; ?>auth/register.php">
                            <i class="fas fa-user-plus me-1"></i> Daftar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

