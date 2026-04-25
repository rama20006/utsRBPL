<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Desktop Sidebar -->
<div class="sidebar-modern d-none d-lg-flex flex-column">
    <div class="p-4">
        <a href="dashboard_admin.php" class="text-decoration-none">
            <h5 class="fw-bold mb-0" style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="fas fa-building me-2"></i>Admin Panel
            </h5>
        </a>
        <hr class="my-4">
    </div>
    <nav class="nav flex-column flex-grow-1">
        <a href="dashboard_admin.php" class="nav-link <?php echo ($currentPage == 'dashboard_admin.php') ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="kamar.php" class="nav-link <?php echo ($currentPage == 'kamar.php') ? 'active' : ''; ?>">
            <i class="fas fa-bed"></i> Kelola Kamar
        </a>
        <a href="pengajuan.php" class="nav-link <?php echo ($currentPage == 'pengajuan.php') ? 'active' : ''; ?>">
            <i class="fas fa-clipboard-list"></i> Pengajuan Sewa
        </a>
        <a href="penghuni.php" class="nav-link <?php echo ($currentPage == 'penghuni.php') ? 'active' : ''; ?>">
            <i class="fas fa-users"></i> Data Penghuni
        </a>
        <a href="laporan.php" class="nav-link <?php echo ($currentPage == 'laporan.php') ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i> Laporan
        </a>
    </nav>
    <div class="p-3 mt-auto">
        <a href="../auth/logout.php" class="btn btn-outline-danger w-100 rounded-pill" onclick="return confirm('Yakin ingin logout?')">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>
</div>

<!-- Mobile Topbar -->
<div class="d-lg-none bg-white border-bottom p-3 d-flex justify-content-between align-items-center sticky-top">
    <h5 class="fw-bold mb-0" style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
        <i class="fas fa-building me-2"></i>Admin
    </h5>
    <button class="btn btn-primary rounded-pill" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
        <i class="fas fa-bars"></i>
    </button>
</div>

<!-- Mobile Sidebar Offcanvas -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold">
            <i class="fas fa-building me-2 text-primary"></i>Admin Panel
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <nav class="nav flex-column">
            <a href="dashboard_admin.php" class="nav-link <?php echo ($currentPage == 'dashboard_admin.php') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="kamar.php" class="nav-link <?php echo ($currentPage == 'kamar.php') ? 'active' : ''; ?>">
                <i class="fas fa-bed me-2"></i> Kelola Kamar
            </a>
            <a href="pengajuan.php" class="nav-link <?php echo ($currentPage == 'pengajuan.php') ? 'active' : ''; ?>">
                <i class="fas fa-clipboard-list me-2"></i> Pengajuan Sewa
            </a>
            <a href="penghuni.php" class="nav-link <?php echo ($currentPage == 'penghuni.php') ? 'active' : ''; ?>">
                <i class="fas fa-users me-2"></i> Data Penghuni
            </a>
            <a href="laporan.php" class="nav-link <?php echo ($currentPage == 'laporan.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-line me-2"></i> Laporan
            </a>
            <hr class="my-3">
            <a href="../auth/logout.php" class="btn btn-outline-danger rounded-pill">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </nav>
    </div>
