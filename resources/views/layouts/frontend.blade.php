<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Royal Engimech') - Industrial Solutions</title>
    <meta name="description" content="@yield('meta_description', 'Leading provider of precision engineering and industrial fabrication services.')">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/frontend.css') }}">
    
    @yield('styles')
</head>
<body>
    @php
        $site_settings = \App\Models\Setting::all()->pluck('value', 'key');
    @endphp

    <!-- Navbar -->
    <header class="navbar">
        <div class="container navbar-container">
            <a href="/" class="logo">
                {{ $site_settings['site_name'] ?? 'Royal Engimech' }}
            </a>
            
            <nav class="nav-links">
                <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                <a href="/about-us" class="{{ request()->is('about-us') ? 'active' : '' }}">About Us</a>
                <a href="/products" class="{{ request()->is('products*') ? 'active' : '' }}">Products</a>
                <a href="/gallery" class="{{ request()->is('gallery') ? 'active' : '' }}">Gallery</a>
                <a href="/contact-us" class="nav-cta {{ request()->is('contact-us') ? 'active' : '' }}">Contact Us</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-logo">{{ $site_settings['site_name'] ?? 'Royal Engimech' }}</div>
                    <p>{{ $site_settings['footer_about'] ?? 'Leading provider of precision engineering and industrial fabrication services.' }}</p>
                </div>
                <div>
                    <h4 class="mb-4 text-white font-bold">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="hover:text-accent">Home</a></li>
                        <li><a href="/about-us" class="hover:text-accent">About Us</a></li>
                        <li><a href="/products" class="hover:text-accent">Products</a></li>
                        <li><a href="/gallery" class="hover:text-accent">Gallery</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="mb-4 text-white font-bold">Contact Info</h4>
                    <ul class="space-y-2 text-sm">
                        <li><i class="fas fa-map-marker-alt mr-2 text-accent"></i> {{ $site_settings['address'] ?? 'GIDC, Rajkot, Gujarat' }}</li>
                        <li><i class="fas fa-phone mr-2 text-accent"></i> {{ $site_settings['phone'] ?? '+91 98765 43210' }}</li>
                        <li><i class="fas fa-envelope mr-2 text-accent"></i> {{ $site_settings['email'] ?? 'info@royal.com' }}</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} {{ $site_settings['site_name'] ?? 'Royal Engimech' }}. All Rights Reserved.
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
