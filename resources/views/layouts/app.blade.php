<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Legal - @yield('title')</title>
    @vite(['resources/css/app.css'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
        }
        
        /* Navbar Slim */
        .navbar {
            background: white;
            border-bottom: 1px solid #e9ecef;
            padding: 0;
        }
        
        .navbar-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.1rem;
            color: #1e293b;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 0;
        }
        
        .navbar-brand i {
            color: #3b82f6;
            font-size: 1.2rem;
        }
        
        /* Menu Slim */
        .nav-menu {
            display: flex;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
            height: 100%;
        }
        
        .nav-item {
            list-style: none;
            position: relative;
        }
        
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 14px 16px;
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            position: relative;
        }
        
        .nav-link i {
            font-size: 0.85rem;
        }
        
        .nav-link:hover {
            color: #3b82f6;
            background: none;
        }
        
        /* Active with underline only */
        .nav-link.active {
            color: #3b82f6;
            background: none;
        }
        
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 16px;
            right: 16px;
            height: 2px;
            background: #3b82f6;
            border-radius: 2px;
        }
        
        /* Main Container */
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 24px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-container {
                padding: 0 16px;
                flex-wrap: wrap;
            }
            
            .navbar-brand {
                font-size: 1rem;
                padding: 12px 0;
            }
            
            .nav-link {
                padding: 10px 12px;
                font-size: 0.8rem;
            }
            
            .nav-link.active::after {
                left: 12px;
                right: 12px;
            }
            
            .main-container {
                padding: 16px;
            }
        }
        
        @media (max-width: 640px) {
            .navbar-container {
                flex-direction: column;
                padding: 8px 16px;
            }
            
            .navbar-brand {
                padding: 8px 0;
            }
            
            .nav-menu {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .nav-link {
                padding: 8px 12px;
                font-size: 0.8rem;
            }
            
            .nav-link.active::after {
                left: 12px;
                right: 12px;
                height: 2px;
            }
            
            .main-container {
                padding: 12px;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container d-flex justify-content-between align-items-center flex-wrap">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-gavel"></i>
                <span>Sistem Legal</span>
            </a>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                       href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('perizinan*') ? 'active' : '' }}" 
                       href="{{ route('perizinan.index') }}">
                        <i class="fas fa-id-card"></i>
                        <span>Perizinan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('perjanjian*') ? 'active' : '' }}" 
                       href="{{ route('perjanjian.index') }}">
                        <i class="fas fa-file-signature"></i>
                        <span>Perjanjian</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pelaporan.matrix*') ? 'active' : '' }}" 
                    href="{{ route('pelaporan.matrix') }}">
                        <i class="fas fa-chart-line"></i> Pelaporan
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-container">
        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: '{{ session('success') }}',
                        confirmButtonColor: '#16a34a',
                        confirmButtonText: 'OK',
                        timer: 2500,
                        timerProgressBar: true
                    });
                });
            </script>
        @endif

        @if($errors->any())
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    html: `
                        @foreach($errors->all() as $error)
                            <div style="margin-bottom:6px;">• {{ $error }}</div>
                        @endforeach
                    `,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'OK'
                });
            </script>
        @endif

        @yield('content')
    </div>

    @vite(['resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>