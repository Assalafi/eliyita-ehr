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
            }
        }
        
        @media (max-width: 768px) {
            .main-wrapper {
                flex-direction: column !important;
            }
            
            .main-content {
                width: 100% !important;
                margin-left: 0 !important;
            }
            
            .main-content-inner {
                padding: 1rem !important;
            }
            
            /* Sidebar mobile adjustments */
            .sidebar {
                position: fixed !important;
                z-index: 1050 !important;
                height: 100vh !important;
                transform: translateX(-100%) !important;
                transition: transform 0.3s ease !important;
            }
            
            .sidebar.show {
                transform: translateX(0) !important;
            }
            
            /* Header mobile adjustments */
            .header {
                padding: 0.5rem 1rem !important;
            }
            
            /* Table responsive */
            .table {
                font-size: 0.875rem !important;
            }
            
            .card {
                margin-bottom: 1rem !important;
            }
        }
    </style>
    @include('partials.preloader')
    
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
            
            if (burgerMenu && sidebar) {
                burgerMenu.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
                
                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768) {
                        if (!sidebar.contains(e.target) && !burgerMenu.contains(e.target)) {
                            sidebar.classList.remove('show');
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
