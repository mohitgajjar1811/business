@extends('layouts.frontend')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h1 class="animate-fade-in">Precision Engineering Solutions</h1>
            <p>Providing state-of-the-art Laser Cutting, Plasma Cutting, and Custom Fabrication for Industrial Excellence.</p>
            <div class="flex justify-center gap-4">
                <a href="/products" class="btn btn-primary">Explore Products</a>
                <a href="/contact-us" class="btn bg-white text-primary hover:bg-gray-100">Get a Quote</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <span></span>
            </div>
            <div class="service-grid">
                <div class="service-card">
                    <i class="fas fa-microchip"></i>
                    <h3 class="text-xl font-bold mb-2">Laser Cutting</h3>
                    <p class="text-gray-600">High-precision laser cutting for complex geometries with minimal heat-affected zones.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-bolt"></i>
                    <h3 class="text-xl font-bold mb-2">Plasma Cutting</h3>
                    <p class="text-gray-600">Efficient and powerful plasma cutting for thick metal plates and industrial components.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-tools"></i>
                    <h3 class="text-xl font-bold mb-2">Custom Fabrication</h3>
                    <p class="text-gray-600">End-to-end metal fabrication solutions tailored to your specific industrial requirements.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section bg-secondary">
        <div class="container">
            <div class="section-title">
                <h2>Product Categories</h2>
                <span></span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach($categories as $category)
                <a href="/products?category={{ $category->slug }}" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-primary text-2xl mb-4">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-500 line-clamp-2">{{ $category->description }}</p>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Featured Products</h2>
                <span></span>
            </div>
            <div class="product-grid">
                @foreach($featured_products as $product)
                <div class="product-card group">
                    <div class="product-image">
                        <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-info">
                        <p class="text-xs text-accent font-bold uppercase mb-1">{{ $product->category->name }}</p>
                        <h3 class="font-bold text-lg">{{ $product->name }}</h3>
                        <a href="/products/{{ $product->slug }}" class="mt-4 inline-block text-primary font-bold hover:text-accent transition">
                            View Details <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-12">
                <a href="/products" class="btn btn-primary">View All Products</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section bg-primary text-white text-center">
        <div class="container">
            <h2 class="text-3xl font-bold mb-4">Have an Industrial Requirement?</h2>
            <p class="text-xl mb-8 opacity-90">Our engineers are ready to help you with precision solutions.</p>
            <a href="/contact-us" class="btn bg-accent text-white hover:bg-orange-600">Request a Free Quote</a>
        </div>
    </section>
@endsection
