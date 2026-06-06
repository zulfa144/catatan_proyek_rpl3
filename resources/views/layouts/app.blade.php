<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Catatan Proyek RPL - @yield('title')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: #f4f7fc;
            overflow-x: hidden;
        }
        
        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .sidebar-brand {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-brand h4 {
            color: white;
            font-weight: 700;
            margin: 0;
            font-size: 20px;
        }
        
        .sidebar-brand i {
            font-size: 28px;
            margin-right: 10px;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 25px;
            margin: 8px 15px;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            margin-right: 15px;
            font-size: 18px;
            width: 25px;
            text-align: center;
        }
        
        .logout-btn {
            position: absolute;
            bottom: 30px;
            left: 15px;
            right: 15px;
        }
        
        .logout-btn .nav-link {
            background: rgba(255, 255, 255, 0.2);
            justify-content: center;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .logout-btn .nav-link:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        
        /* Topbar */
        .topbar {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .topbar .welcome-text {
            color: #666;
            font-size: 14px;
        }
        
        .topbar .welcome-text strong {
            color: #333;
            font-size: 16px;
        }
        
        .topbar .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        /* Cards Styling */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card .stat-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 50px;
            opacity: 0.1;
        }
        
        .stat-card .stat-label {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .stat-card .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #333;
        }
        
        .card-primary { border-left: 4px solid #667eea; }
        .card-primary .stat-label { color: #667eea; }
        
        .card-warning { border-left: 4px solid #f59e0b; }
        .card-warning .stat-label { color: #f59e0b; }
        
        .card-info { border-left: 4px solid #06b6d4; }
        .card-info .stat-label { color: #06b6d4; }
        
        .card-success { border-left: 4px solid #10b981; }
        .card-success .stat-label { color: #10b981; }
        
        /* Table Card */
        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .table-card .card-header {
            background: white;
            border-bottom: 2px solid #f4f7fc;
            padding: 20px 25px;
        }
        
        .table-card .card-header h5 {
            margin: 0;
            font-weight: 600;
            color: #333;
        }
        
        .table-card .card-body {
            padding: 25px;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
            color: white !important;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        /* Mobile Toggle Button */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1001;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        /* RESPONSIVE CSS */
        @media (max-width: 992px) {
            .sidebar {
                margin-left: -260px;
            }
            
            .sidebar.show {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0;
                padding: 80px 15px 30px;
            }
            
            .sidebar-toggle {
                display: block;
            }
            
            .sidebar-overlay.show {
                display: block;
            }
            
            .topbar {
                padding: 15px;
                margin-top: 0;
            }
            
            .table-card .card-body {
                padding: 15px;
            }
        }
        
        @media (max-width: 768px) {
            .stat-card {
                margin-bottom: 15px;
            }
            
            .stat-card .stat-value {
                font-size: 28px;
            }
            
            .stat-card .stat-label {
                font-size: 12px;
            }
            
            /* Table Card Style for Mobile */
            .table-responsive {
                border: none;
            }
            
            .table thead {
                display: none;
            }
            
            .table, .table tbody, .table tr, .table td {
                display: block;
                width: 100%;
            }
            
            .table tr {
                margin-bottom: 15px;
                border: 1px solid #e0e0e0;
                border-radius: 10px;
                padding: 10px;
                background: white;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            }
            
            .table td {
                text-align: right !important;
                padding: 8px 10px !important;
                border: none;
                position: relative;
                padding-left: 45% !important;
            }
            
            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                top: 8px;
                font-weight: 600;
                text-align: left;
                color: #667eea;
                font-size: 13px;
            }
            
            .table td strong {
                display: block;
                margin-bottom: 5px;
            }
            
            .d-flex.gap-2 {
                flex-wrap: wrap;
                justify-content: flex-end !important;
            }
            
            .btn-sm {
                padding: 6px 10px !important;
                font-size: 12px !important;
            }
        }
        
        @media (max-width: 576px) {
            .main-content {
                padding: 70px 10px 20px;
            }
            
            .topbar {
                padding: 12px 15px;
            }
            
            .topbar .welcome-text {
                font-size: 12px;
            }
            
            .topbar .welcome-text strong {
                font-size: 14px;
                display: block;
            }
            
            .user-avatar {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }
            
            h3 {
                font-size: 20px !important;
            }
            
            .card-header h5 {
                font-size: 16px !important;
            }
            
            .btn-primary-custom {
                padding: 8px 15px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    @auth
    <!-- Toggle Button untuk Mobile -->
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><i class="fas fa-project-diagram"></i> PROYEK RPL</h4>
        </div>
        
        <ul class="nav flex-column mt-4">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                   href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('proyek.*') ? 'active' : '' }}" 
                   href="{{ route('proyek.index') }}">
                    <i class="fas fa-folder"></i> Data Proyek
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" 
                   href="{{ route('laporan.index') }}">
                    <i class="fas fa-file-alt"></i> Laporan
                </a>
            </li>
        </ul>
        
        <div class="logout-btn">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link w-100 border-0 bg-transparent text-white">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div>
                <span class="welcome-text">Selamat datang,</span>
                <strong>{{ Auth::user()->name }}</strong>
            </div>
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Content -->
        @yield('content')
    </div>
    @else
    @yield('guest')
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.querySelector('.sidebar-overlay').classList.toggle('show');
        }
        
        // Auto close sidebar when clicking on a link (mobile)
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 992) {
                    toggleSidebar();
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>