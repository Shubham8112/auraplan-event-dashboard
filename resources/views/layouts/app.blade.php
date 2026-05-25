<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- SEO Optimization -->
    <title>@yield('title', 'AuraPlan | Luxury Event & Wedding Planner Dashboard')</title>
    <meta name="description" content="Organize weddings and high-end events effortlessly. Track guest RSVPs, manage budgets in real-time, and coordinate premium vendors on AuraPlan.">
    <link rel="icon" type="image/png" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>✨</text></svg>">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js for High-end visualizations -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Ambient Glowing Backdrops for Premium Aesthetic -->
    <div class="ambient-glow glow-top-left"></div>
    <div class="ambient-glow glow-bottom-right"></div>

    <!-- Luxury Navigation Bar -->
    <nav class="luxury-nav">
        <div class="nav-container">
            <a href="{{ route('dashboard') }}" class="nav-logo" id="nav-logo-id">
                <span class="logo-sparkle">✨</span> AuraPlan
            </a>
            
            <div class="nav-links">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') || Route::is('events.show') ? 'active' : '' }}" id="nav-dash-id">
                        <i class="fa-solid fa-chart-line"></i> Dashboard
                    </a>
                    <a href="{{ route('vendors.index') }}" class="nav-link {{ Route::is('vendors.index') ? 'active' : '' }}" id="nav-vendors-id">
                        <i class="fa-solid fa-store"></i> Vendors Catalog
                    </a>
                    
                    <span class="nav-separator">|</span>
                    
                    <div class="user-profile-menu">
                        <span class="profile-greeting">
                            <i class="fa-solid fa-user-circle"></i> {{ Auth::user()->name }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;" id="logout-form-id">
                            @csrf
                            <button type="submit" class="btn-logout" id="btn-logout-id" title="Log Out">
                                <i class="fa-solid fa-power-off"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nav-link {{ Route::is('login') ? 'active' : '' }}" id="nav-login-id">Log In</a>
                    <a href="{{ route('register') }}" class="btn-primary" id="nav-register-id">Get Started</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="main-content">
        <!-- Toast System Notifications -->
        @if (session('success'))
            <div class="toast-notification success animate-slide-in" id="success-toast-id">
                <div class="toast-icon"><i class="fa-solid fa-circle-check"></i></div>
                <div class="toast-content">
                    <p class="toast-title">Success</p>
                    <p class="toast-message">{{ session('success') }}</p>
                </div>
                <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="toast-notification error animate-slide-in" id="error-toast-id">
                <div class="toast-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="toast-content">
                    <p class="toast-title">Notice</p>
                    <p class="toast-message">{{ session('error') }}</p>
                </div>
                <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        @if ($errors->any() && !Route::is('login') && !Route::is('register'))
            <div class="toast-notification error animate-slide-in" id="errors-toast-id">
                <div class="toast-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                <div class="toast-content">
                    <p class="toast-title">Required Fields</p>
                    <ul class="toast-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Luxury Footer -->
    <footer class="luxury-footer">
        <div class="footer-content">
            <p>&copy; {{ date('Y') }} AuraPlan. Designed for elite wedding planners. All rights reserved.</p>
            <p class="footer-tagline">Making magnificent moments, flawlessly coordinated.</p>
        </div>
    </footer>

</body>
</html>
