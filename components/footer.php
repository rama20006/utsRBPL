<?php
$basePath = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false || strpos($_SERVER['PHP_SELF'], '/calon/') !== false || strpos($_SERVER['PHP_SELF'], '/auth/') !== false) ? '../' : '';
?>
<footer class="mt-auto py-5" style="background: rgba(17, 24, 39, 0.8); border-top: 1px solid rgba(255, 255, 255, 0.06);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <p class="mb-0" style="color: #64748b;">
                    <i class="fas fa-building me-2" style="color: #06b6d4;"></i>
                    <strong style="color: #94a3b8;">Sistem Informasi Kost</strong> 
                    <span style="color: #475569;">&copy; <?php echo date('Y'); ?></span>
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small style="color: #475569;">Dibuat dengan <i class="fas fa-heart" style="color: #f43f5e;"></i> untuk kenyamanan Anda</small>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

