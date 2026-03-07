<!DOCTYPE html>
<html lang="en">
<head>
    <!-- SEO Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Primary Meta Tags -->
    <title>@yield('title', 'Dashboard') - {{ setting('system_name', 'Eliyita') }} EHR</title>
    <meta name="title" content="@yield('seo_title', 'Dashboard - ' . setting('system_full_name', 'Eliyita Electronic Health Records'))">
    <meta name="description" content="@yield('seo_description', setting('meta_description', 'Comprehensive Electronic Health Record system. Manage patients, appointments, medical records, and healthcare services.'))">
    <meta name="keywords" content="@yield('seo_keywords', setting('meta_keywords', 'EHR, Electronic Health Record, Healthcare, Medical Records, Patient Management, Digital Health'))">
    <meta name="author" content="{{ setting('meta_author', 'Eliyita') }}">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', 'Dashboard - ' . setting('system_full_name', 'Eliyita Electronic Health Records'))">
    <meta property="og:description" content="@yield('og_description', setting('meta_description', 'Comprehensive Electronic Health Record system.'))">
    <meta property="og:image" content="@yield('og_image', setting('share_image') ? asset('storage/' . setting('share_image') . '?v=' . filemtime(storage_path('app/public/' . setting('share_image')))) : url('/assets/images/og-image.jpg?v=' . filemtime(public_path('assets/images/og-image.jpg'))))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ setting('system_name', 'Eliyita') }} EHR Dashboard">
    <meta property="og:site_name" content="{{ setting('system_name', 'Eliyita') }} EHR">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('twitter_title', 'Dashboard - ' . setting('system_full_name', 'Eliyita Electronic Health Records'))">
    <meta property="twitter:description" content="@yield('twitter_description', setting('meta_description', 'Comprehensive Electronic Health Record system.'))">
    <meta property="twitter:image" content="@yield('twitter_image', setting('share_image') ? asset('storage/' . setting('share_image') . '?v=' . filemtime(storage_path('app/public/' . setting('share_image')))) : url('/assets/images/og-image.jpg?v=' . filemtime(public_path('assets/images/og-image.jpg'))))">
    <meta property="twitter:image:alt" content="{{ setting('system_name', 'Eliyita') }} EHR Dashboard">
    
    <!-- Additional Meta Tags -->
    <meta name="theme-color" content="#016634">
    <meta name="application-name" content="{{ setting('system_name', 'Eliyita') }} EHR">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    
    <!-- Styles -->
    @include('partials.styles')
    @stack('styles')
</head>
<body class="boxed-size">
    <style>
        /* Mobile responsive fixes */
        @media (max-width: 1440px) {
            .boxed-size {
                width: 100% !important;
                margin: 0 !important;
                max-width: none !important;
            }
        }
        
        @media (max-width: 992px) {
            .container-fluid {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
        }
        
        @media (max-width: 768px) {
            /* Full width container */
            .container-fluid {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }
            
            /* Main layout adjustments */
            .main-wrapper {
                flex-direction: column !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .main-content {
                width: 100% !important;
                margin-left: 0 !important;
                padding: 0 !important;
            }
            
            .main-content-inner {
                padding: 0.75rem !important;
            }
            
            /* Sidebar mobile adjustments */
            .sidebar {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                z-index: 1050 !important;
                width: 280px !important;
                height: 100vh !important;
                background: white !important;
                box-shadow: 2px 0 10px rgba(0,0,0,0.1) !important;
                transform: translateX(-100%) !important;
                transition: transform 0.3s ease !important;
                overflow-y: auto !important;
            }
            
            .sidebar.show {
                transform: translateX(0) !important;
            }
            
            /* Header mobile adjustments */
            .header {
                padding: 0.75rem !important;
                margin-bottom: 0.5rem !important;
                position: sticky !important;
                top: 0 !important;
                z-index: 100 !important;
                background: white !important;
            }
            
            .header-area {
                padding: 0.5rem 0 !important;
            }
            
            /* Typography adjustments */
            h1 { font-size: 1.75rem !important; }
            h2 { font-size: 1.5rem !important; }
            h3 { font-size: 1.25rem !important; }
            h4 { font-size: 1.125rem !important; }
            h5 { font-size: 1rem !important; }
            h6 { font-size: 0.875rem !important; }
            
            /* Card adjustments */
            .card {
                margin-bottom: 0.75rem !important;
                border-radius: 0.5rem !important;
            }
            
            .card-body {
                padding: 1rem !important;
            }
            
            /* Table responsive */
            .table {
                font-size: 0.8125rem !important;
                margin-bottom: 0 !important;
                display: block !important;
                overflow-x: auto !important;
                white-space: nowrap !important;
                -webkit-overflow-scrolling: touch !important;
            }
            
            .table thead {
                display: block !important;
            }
            
            .table tbody {
                display: block !important;
            }
            
            .table tr {
                display: table !important;
                width: 100% !important;
                table-layout: fixed !important;
            }
            
            .table th,
            .table td {
                padding: 0.5rem !important;
                vertical-align: middle !important;
                min-width: 80px !important;
            }
            
            /* Card-style table for mobile */
            @media (max-width: 640px) {
                .table {
                    display: block !important;
                    font-size: 0.875rem !important;
                }
                
                .table thead {
                    display: none !important;
                }
                
                .table tbody,
                .table tr,
                .table td {
                    display: block !important;
                    width: 100% !important;
                }
                
                .table tr {
                    margin-bottom: 1rem !important;
                    border: 1px solid #dee2e6 !important;
                    border-radius: 0.5rem !important;
                    background: white !important;
                    padding: 0.75rem !important;
                }
                
                .table td {
                    border: none !important;
                    padding: 0.5rem 0 !important;
                    position: relative !important;
                    padding-left: 40% !important;
                    white-space: normal !important;
                }
                
                .table td:before {
                    content: attr(data-label) !important;
                    position: absolute !important;
                    left: 0.75rem !important;
                    width: 35% !important;
                    padding-right: 0.5rem !important;
                    font-weight: 600 !important;
                    color: #495057 !important;
                    text-align: left !important;
                    white-space: nowrap !important;
                    overflow: hidden !important;
                    text-overflow: ellipsis !important;
                }
                
                /* Action buttons in table */
                .table td:last-child {
                    display: flex !important;
                    gap: 0.25rem !important;
                    flex-wrap: wrap !important;
                    padding-left: 0.75rem !important;
                }
                
                .table td:last-child:before {
                    display: none !important;
                }
                
                .table .btn-sm {
                    font-size: 0.75rem !important;
                    padding: 0.25rem 0.5rem !important;
                }
            }
            
            /* Button adjustments */
            .btn {
                padding: 0.375rem 0.75rem !important;
                font-size: 0.875rem !important;
            }
            
            .btn-sm {
                padding: 0.25rem 0.5rem !important;
                font-size: 0.8125rem !important;
            }
            
            /* Form adjustments */
            .form-control {
                font-size: 0.875rem !important;
                padding: 0.5rem !important;
            }
            
            .form-select {
                font-size: 0.875rem !important;
                padding: 0.5rem !important;
            }
            
            /* Badge adjustments */
            .badge {
                font-size: 0.6875rem !important;
                padding: 0.25rem 0.5rem !important;
            }
            
            /* Modal adjustments */
            .modal-dialog {
                margin: 0.5rem !important;
                max-width: calc(100% - 1rem) !important;
            }
            
            /* Pagination */
            .pagination {
                flex-wrap: wrap !important;
                justify-content: center !important;
            }
            
            .page-link {
                padding: 0.375rem 0.5rem !important;
                font-size: 0.875rem !important;
            }
        }
        
        @media (max-width: 480px) {
            /* Extra small screens */
            .container-fluid {
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
            
            .main-content-inner {
                padding: 0.5rem !important;
            }
            
            .card-body {
                padding: 0.75rem !important;
            }
            
            .table {
                font-size: 0.75rem !important;
            }
            
            .table th,
            .table td {
                padding: 0.375rem 0.25rem !important;
            }
            
            .btn {
                padding: 0.3125rem 0.625rem !important;
                font-size: 0.8125rem !important;
            }
            
            .sidebar {
                width: 250px !important;
            }
        }
    </style>
    @include('partials.preloader')
    
    <!-- Mobile sidebar backdrop -->
    <div class="sidebar-backdrop" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1040;"></div>
    
    <div class="container-fluid">
        <div class="main-wrapper d-flex">
            @include('partials.sidebar')

            <div class="main-content flex-grow-1">
                @include('partials.header')

                <div class="main-content-inner p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    @include('partials.scripts')
    @stack('scripts')
    <script>
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const burgerMenu = document.getElementById('header-burger-menu');
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.querySelector('.sidebar-backdrop');
            
            function openSidebar() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.add('show');
                    backdrop.style.display = 'block';
                    document.body.style.overflow = 'hidden';
                }
            }
            
            function closeSidebar() {
                sidebar.classList.remove('show');
                backdrop.style.display = 'none';
                document.body.style.overflow = '';
            }
            
            if (burgerMenu && sidebar && backdrop) {
                burgerMenu.addEventListener('click', function() {
                    if (sidebar.classList.contains('show')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });
                
                // Close sidebar when clicking backdrop
                backdrop.addEventListener('click', closeSidebar);
                
                // Close sidebar when pressing Escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                        closeSidebar();
                    }
                });
                
                // Close sidebar on window resize if > 768px
                window.addEventListener('resize', function() {
                    if (window.innerWidth > 768) {
                        closeSidebar();
                    }
                });
            }
            
            // Add data-label attributes to table cells for mobile
            function addTableDataLabels() {
                const tables = document.querySelectorAll('.table');
                tables.forEach(table => {
                    const headers = table.querySelectorAll('thead th');
                    const rows = table.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const cells = row.querySelectorAll('td');
                        cells.forEach((cell, index) => {
                            if (headers[index]) {
                                const labelText = headers[index].textContent.trim();
                                cell.setAttribute('data-label', labelText);
                            }
                        });
                    });
                });
            }
            
            // Run on page load
            addTableDataLabels();
            
            // Re-run after AJAX content loads
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.addedNodes.length) {
                        addTableDataLabels();
                    }
                });
            });
            
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        });
    </script>
</body>
</html>
