<?php
if (!isset($title)) $title = 'Sistem Kost';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --bg-primary: #0b0f19;
            --bg-secondary: #111827;
            --bg-card: #1f2937;
            --bg-glass: rgba(31, 41, 55, 0.7);
            --border-subtle: rgba(255, 255, 255, 0.08);
            --border-strong: rgba(255, 255, 255, 0.15);
            
            --accent-cyan: #06b6d4;
            --accent-blue: #3b82f6;
            --accent-purple: #8b5cf6;
            --accent-emerald: #10b981;
            --accent-amber: #f59e0b;
            --accent-rose: #f43f5e;
            
            --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #3b82f6 50%, #8b5cf6 100%);
            --gradient-success: linear-gradient(135deg, #10b981 0%, #06b6d4 100%);
            --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            --gradient-danger: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);
            --gradient-dark: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            --gradient-hero: linear-gradient(135deg, #0ea5e9 0%, #7c3aed 50%, #db2777 100%);
            
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            
            --card-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            --card-shadow-hover: 0 20px 60px rgba(0, 0, 0, 0.6);
            --glow-cyan: 0 0 30px rgba(6, 182, 212, 0.3);
            --glow-blue: 0 0 30px rgba(59, 130, 246, 0.3);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        ::selection {
            background: rgba(6, 182, 212, 0.3);
            color: #fff;
        }
        
        /* Scrollbar Modern */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
        
        /* Glassmorphism Card */
        .modern-card {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            overflow: hidden;
            color: var(--text-primary);
        }
        
        .modern-card:hover {
            box-shadow: var(--card-shadow-hover), var(--glow-cyan);
            border-color: var(--border-strong);
            transform: translateY(-6px);
        }
        
        /* Buttons */
        .btn-gradient-primary {
            background: var(--gradient-primary);
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px 28px;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .btn-gradient-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-gradient-primary:hover::before {
            left: 100%;
        }
        
        .btn-gradient-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(6, 182, 212, 0.4);
            color: white;
        }
        
        .btn-gradient-success {
            background: var(--gradient-success);
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px 28px;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .btn-gradient-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
            color: white;
        }
        
        .btn-gradient-danger {
            background: var(--gradient-danger);
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px 28px;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .btn-gradient-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(244, 63, 94, 0.4);
            color: white;
        }
        
        /* Outline Buttons for Dark Theme */
        .btn-outline-light {
            border: 1px solid var(--border-strong);
            color: var(--text-primary);
            background: transparent;
        }
        
        .btn-outline-light:hover {
            background: rgba(255,255,255,0.1);
            border-color: var(--text-primary);
        }
        
        .btn-outline-secondary {
            border: 1px solid #475569;
            color: var(--text-secondary);
        }
        
        .btn-outline-secondary:hover {
            background: #334155;
            color: var(--text-primary);
        }
        
        /* Forms */
        .form-control-modern {
            border-radius: 12px;
            border: 1px solid #334155;
            padding: 14px 18px;
            transition: var(--transition);
            background: rgba(17, 24, 39, 0.8);
            color: var(--text-primary);
        }
        
        .form-control-modern::placeholder {
            color: var(--text-muted);
        }
        
        .form-control-modern:focus {
            border-color: var(--accent-cyan);
            box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15);
            background: rgba(17, 24, 39, 1);
            color: var(--text-primary);
        }
        
        .input-group-text {
            background: rgba(17, 24, 39, 0.8);
            border: 1px solid #334155;
            border-right: none;
            color: var(--text-muted);
        }
        
        .form-control-modern.border-start-0 {
            border-left: none;
        }
        
        /* Tables */
        .table-modern {
            background: var(--bg-card);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--border-subtle);
        }
        
        .table-modern thead {
            background: var(--gradient-primary);
            color: white;
        }
        
        .table-modern thead th {
            font-weight: 600;
            border: none;
            padding: 16px;
        }
        
        .table-modern tbody td {
            padding: 16px;
            vertical-align: middle;
            border-color: var(--border-subtle);
            color: var(--text-secondary);
        }
        
        .table-modern tbody tr:hover {
            background-color: rgba(6, 182, 212, 0.05);
        }
        
        .table-hover tbody tr:hover td {
            color: var(--text-primary);
        }
        
        /* Badges */
        .badge-modern {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        /* Hero Section */
        .hero-gradient {
            background: var(--gradient-hero);
            position: relative;
            overflow: hidden;
        }
        
        .hero-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .hero-gradient::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(6, 182, 212, 0.2); }
            50% { box-shadow: 0 0 40px rgba(6, 182, 212, 0.4); }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.7s ease-out forwards;
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        
        /* Sidebar */
        .sidebar-modern {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid var(--border-subtle);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            z-index: 1040;
        }
        
        .sidebar-modern .nav-link {
            color: var(--text-secondary);
            padding: 14px 20px;
            border-radius: 12px;
            margin: 4px 12px;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .sidebar-modern .nav-link:hover,
        .sidebar-modern .nav-link.active {
            background: var(--gradient-primary);
            color: white;
            transform: translateX(4px);
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
        }
        
        .sidebar-modern .nav-link i {
            width: 24px;
            margin-right: 12px;
        }
        
        /* Stat Cards */
        .stat-card {
            border-radius: 20px;
            padding: 28px;
            color: white;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border-subtle);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }
        
        .stat-card-icon {
            font-size: 2.5rem;
            opacity: 0.9;
            margin-bottom: 16px;
        }
        
        /* Navbar */
        .navbar-modern {
            background: rgba(11, 15, 25, 0.85) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid var(--border-subtle);
        }
        
        .navbar-modern .navbar-brand {
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }
        
        .navbar-modern .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .navbar-modern .nav-link:hover {
            color: var(--text-primary) !important;
        }
        
        /* Page Header */
        .page-header {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 28px 36px;
            margin-bottom: 28px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--border-subtle);
        }
        
        /* Floating Label Style */
        .form-floating-modern .form-control {
            border-radius: 14px;
            border: 1px solid #334155;
            height: calc(3.5rem + 2px);
            background: rgba(17, 24, 39, 0.8);
            color: var(--text-primary);
        }
        
        .form-floating-modern .form-control:focus {
            border-color: var(--accent-cyan);
            box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15);
        }
        
        .form-floating-modern label {
            padding-left: 16px;
            color: var(--text-muted);
        }
        
        /* List Group Modern */
        .list-group-modern .list-group-item {
            border: 1px solid var(--border-subtle);
            border-radius: 14px !important;
            margin-bottom: 10px;
            background: var(--bg-glass);
            backdrop-filter: blur(10px);
            transition: var(--transition);
            color: var(--text-primary);
        }
        
        .list-group-modern .list-group-item:hover {
            transform: translateX(6px);
            border-color: var(--border-strong);
            background: rgba(31, 41, 55, 0.9);
        }
        
        /* Alert styling for dark theme */
        .alert {
            border: 1px solid var(--border-subtle);
            background: var(--bg-glass);
            backdrop-filter: blur(10px);
            color: var(--text-primary);
        }
        
        .alert-success {
            border-color: rgba(16, 185, 129, 0.3);
            background: rgba(16, 185, 129, 0.1);
        }
        
        .alert-danger {
            border-color: rgba(244, 63, 94, 0.3);
            background: rgba(244, 63, 94, 0.1);
        }
        
        .alert-warning {
            border-color: rgba(245, 158, 11, 0.3);
            background: rgba(245, 158, 11, 0.1);
            color: #fbbf24;
        }
        
        /* Background utility classes */
        .bg-light {
            background-color: rgba(31, 41, 55, 0.5) !important;
        }
        
        .bg-white {
            background-color: var(--bg-secondary) !important;
        }
        
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        .text-primary {
            color: var(--accent-cyan) !important;
        }
        
        /* Table light override for dark theme */
        .table-light {
            --bs-table-bg: rgba(31, 41, 55, 0.8);
            --bs-table-color: var(--text-primary);
            --bs-table-border-color: var(--border-subtle);
        }
        
        /* Card shadow for bootstrap cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
        }
        
        .card-body {
            color: var(--text-secondary);
        }
        
        .shadow {
            box-shadow: var(--card-shadow) !important;
        }
        
        .shadow-sm {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3) !important;
        }
        
        /* Admin specific dark overrides */
        .admin-content {
            background: var(--bg-primary);
            min-height: 100vh;
        }
        
        /* Form select dark */
        .form-select, select.form-control {
            background-color: rgba(17, 24, 39, 0.8);
            border: 1px solid #334155;
            color: var(--text-primary);
        }
        
        .form-select:focus {
            border-color: var(--accent-cyan);
            box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15);
        }
        
        /* Modal dark */
        .modal-content {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
        }
        
        .modal-header {
            border-bottom: 1px solid var(--border-subtle);
        }
        
        .modal-footer {
            border-top: 1px solid var(--border-subtle);
        }
        
        /* Dropdown dark */
        .dropdown-menu {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            box-shadow: var(--card-shadow);
        }
        
        .dropdown-item {
            color: var(--text-secondary);
        }
        
        .dropdown-item:hover {
            background: rgba(6, 182, 212, 0.1);
            color: var(--text-primary);
        }
        
        /* Offcanvas dark */
        .offcanvas {
            background: var(--bg-card);
            border-right: 1px solid var(--border-subtle);
        }
        
        .offcanvas-header {
            border-bottom: 1px solid var(--border-subtle);
        }
        
        /* Button close */
        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
    </style>
</head>

