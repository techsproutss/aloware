<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Digital Catalogue</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            overflow-x: hidden;
        }
        
        #sidebar {
            min-height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1041;
            background: white;
            border-right: 1px solid #e0e0e0;
            transition: transform 0.3s ease-in-out;
            overflow-y: auto;
        }
        
        #sidebar.collapsed {
            transform: translateX(-100%);
        }
        
        #content {
            transition: all 0.3s;
            width: calc(100% - 250px);
            margin-left: 250px;
        }
        
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            }
            
            #sidebar.show {
                transform: translateX(0);
            }
            
            #content {
                width: 100%;
                margin-left: 0;
            }
            
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1040;
                display: none;
            }
            
            .sidebar-overlay.show {
                display: block;
            }
        }
        
        .sidebar-link {
            display: block;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .sidebar-link:hover {
            background-color: #f8f9fa;
        }
        
        .sidebar-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .nav-item .dropdown-menu {
            position: absolute;
        }
        
        .content-wrapper {
            min-height: calc(100vh - 56px);
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin-bottom: 1rem;
        }
        
        #sidebarClose {
            position: absolute;
            top: 10px;
            right: 10px;
            display: none;
        }
        
        @media (max-width: 768px) {
            #sidebarClose {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <nav id="sidebar" class="bg-white">
        <button id="sidebarClose" class="btn btn-link text-dark">
            <i class="fas fa-times"></i>
        </button>
        <div class="p-3">
            <img src="{{ asset('assets/brand/logo.png') }}" alt="logo" style="width: 150px;">
            <hr>
            
            <div class="mb-4">
                <div class="text-muted small text-uppercase fw-bold px-3">Main</div>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </div>
            
            <div class="mb-4">
                <div class="text-muted small text-uppercase fw-bold px-3">Products</div>
                <a href="{{ route('admin.categories.index') }}" class="sidebar-link">
                    <i class="fas fa-th-large"></i> Categories
                </a>
                
                <a href="{{ route('admin.subcategories.index') }}" class="sidebar-link">
                    <i class="fas fa-th"></i> Sub Categories
                </a>
                <a href="{{ route('admin.products.index') }}" class="sidebar-link">
                    <i class="fas fa-box"></i> Products
                </a>
                <a href="{{ route('admin.variants.index') }}" class="sidebar-link">
                    <i class="fas fa-boxes"></i> Product Variants
                </a>
            </div>
            
            <div class="mb-4">
                <div class="text-muted small text-uppercase fw-bold px-3">Leads</div>
                <a href="{{ route('admin.prospects.index') }}" class="sidebar-link">
                    <i class="fas fa-users"></i> Prospects
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay"></div>

    <!-- Main Content -->
    <div id="content" class="flex-grow-1">
        <!-- Top Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
            <div class="container-fluid">
                <button class="btn btn-link" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content Wrapper -->
        <div class="content-wrapper">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    @yield('breadcrumb')
                </ol>
            </nav>

            <!-- Page Title -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">@yield('page_title')</h1>
                @yield('page_actions')
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Main Content -->
            @yield('content')
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/35.0.1/classic/ckeditor.js"></script>
<!-- jQuery (if needed) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.querySelector('.sidebar-overlay');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const body = document.body;
        const content = document.getElementById('content');

        // Sidebar toggle function
        function toggleSidebar() {
            // For small screens
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
                body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
            } 
            // For larger screens
            else {
                sidebar.classList.toggle('collapsed');
                content.style.width = sidebar.classList.contains('collapsed') ? '100%' : 'calc(100% - 250px)';
                content.style.marginLeft = sidebar.classList.contains('collapsed') ? '0' : '250px';
            }
        }

        // Event listeners
        sidebarToggle.addEventListener('click', toggleSidebar);
        sidebarClose.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', toggleSidebar);

        // Close sidebar on link click in mobile view
        const sidebarLinks = document.querySelectorAll('.sidebar-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    toggleSidebar();
                }
            });
        });

        // Responsive sidebar behavior
        window.addEventListener('resize', function() {
            // Reset sidebar for different screen sizes
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
                body.style.overflow = '';
                sidebar.classList.remove('collapsed');
                content.style.width = 'calc(100% - 250px)';
                content.style.marginLeft = '250px';
            } else {
                sidebar.classList.add('collapsed');
                content.style.width = '100%';
                content.style.marginLeft = '0';
            }
        });

        // Auto-hide alerts after 5 seconds
        window.setTimeout(function () {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>

@stack('scripts')
</body>
</html>