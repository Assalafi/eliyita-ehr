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
            
            /* Make all table parents scrollable */
            .table-responsive,
            .card-body,
            .card {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
            }
            
            .table {
                font-size: 0.8125rem !important;
                white-space: nowrap !important;
            }
            
            .table th,
            .table td {
                padding: 0.5rem 0.4rem !important;
                vertical-align: middle !important;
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
            
            /* Loading states */
            .spinner-border-sm {
                width: 1rem !important;
                height: 1rem !important;
                border-width: 0.1em !important;
            }
            
            button:disabled,
            input[type="submit"]:disabled {
                pointer-events: none !important;
            }
            
            button:disabled .spinner-border,
            input[type="submit"]:disabled .spinner-border {
                animation: spinner-border 0.75s linear infinite !important;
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
        });

        // Universal button loading state to prevent multiple submissions
        document.addEventListener('DOMContentLoaded', function() {
            // Handle all form submissions
            document.addEventListener('submit', function(e) {
                const submitBtn = e.target.querySelector('button[type="submit"], input[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    const originalText = submitBtn.innerHTML;
                    const originalValue = submitBtn.value;
                    
                    // Disable button and show loading state
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.7';
                    submitBtn.style.cursor = 'not-allowed';
                    
                    // Set loading text
                    if (submitBtn.tagName === 'INPUT') {
                        submitBtn.value = 'Loading...';
                    } else {
                        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
                    }
                    
                    // Store original values for potential restoration
                    submitBtn.dataset.originalText = originalText;
                    submitBtn.dataset.originalValue = originalValue;
                }
            });
            
            // Handle all button clicks (for non-form buttons)
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('button:not([type="submit"]):not([disabled]), a.btn:not([href^="#"]):not([disabled])');
                
                if (btn && !btn.disabled && 
                    (btn.tagName === 'BUTTON' || (btn.tagName === 'A' && btn.classList.contains('btn'))) &&
                    !btn.classList.contains('no-loading')) {
                    
                    // Skip if button is inside a form (form handler will take care of it)
                    if (btn.closest('form')) return;
                    
                    // Skip if button has data-confirm (we'll handle those separately)
                    if (btn.dataset.confirm) return;
                    
                    const originalText = btn.innerHTML;
                    
                    // Disable button and show loading state
                    btn.disabled = true;
                    btn.style.opacity = '0.7';
                    btn.style.cursor = 'not-allowed';
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
                    
                    // Store original text
                    btn.dataset.originalText = originalText;
                    
                    // Re-enable after 3 seconds as fallback
                    setTimeout(() => {
                        if (btn.disabled) {
                            btn.disabled = false;
                            btn.style.opacity = '';
                            btn.style.cursor = '';
                            btn.innerHTML = btn.dataset.originalText || originalText;
                        }
                    }, 3000);
                }
            });
            
            // Handle confirmation buttons
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('[data-confirm]');
                
                if (btn && !btn.disabled) {
                    e.preventDefault();
                    
                    const message = btn.dataset.confirm;
                    const confirmed = confirm(message);
                    
                    if (confirmed) {
                        // Remove data-confirm and trigger click again
                        delete btn.dataset.confirm;
                        btn.click();
                    }
                }
            });
        });

        // Helper function for AJAX requests with loading states
        window.ajaxWithLoading = function(button, url, options = {}) {
            if (button.disabled) return Promise.reject(new Error('Button already disabled'));
            
            const originalText = button.innerHTML;
            
            // Disable and show loading
            button.disabled = true;
            button.style.opacity = '0.7';
            button.style.cursor = 'not-allowed';
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
            
            // Store original text
            button.dataset.originalText = originalText;
            
            // Create fetch options
            const fetchOptions = {
                method: options.method || 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    ...options.headers
                },
                ...options
            };
            
            // Make the request
            return fetch(url, fetchOptions)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    // Restore button on success
                    button.disabled = false;
                    button.style.opacity = '';
                    button.style.cursor = '';
                    button.innerHTML = originalText;
                    
                    if (options.onSuccess) {
                        options.onSuccess(data);
                    }
                    
                    return data;
                })
                .catch(error => {
                    // Restore button on error
                    button.disabled = false;
                    button.style.opacity = '';
                    button.style.cursor = '';
                    button.innerHTML = originalText;
                    
                    if (options.onError) {
                        options.onError(error);
                    } else {
                        console.error('AJAX request failed:', error);
                    }
                    
                    throw error;
                });
        };
    </script>
</body>
</html>
