@extends('layouts.frontend')

@section('title', 'Our Products')

@section('content')
    <div class="bg-primary py-12 text-white">
        <div class="container">
            <h1 class="text-4xl font-bold">Our Products</h1>
            <p class="mt-2 opacity-90">Explore our wide range of high-quality industrial components and materials.</p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Sidebar Filters -->
                <aside class="w-full md:w-1/4">
                    <div class="bg-white p-6 rounded-lg shadow-sm sticky top-24">
                        <form action="{{ route('products.index') }}" method="GET">
                            <h3 class="text-lg font-bold mb-4 border-b pb-2">Search</h3>
                            <div class="mb-6">
                                <input type="text" name="search" placeholder="Search products..." class="w-full p-2 border rounded" value="{{ request('search') }}">
                                <button type="submit" class="w-full bg-primary text-white mt-2 py-2 rounded text-sm font-bold">Search</button>
                            </div>

                            <h3 class="text-lg font-bold mb-4 border-b pb-2">Categories</h3>
                            <ul class="space-y-2">
                                <li>
                                    <a href="/products" class="flex items-center justify-between {{ !request('category') ? 'text-accent font-bold' : 'text-gray-600' }}">
                                        All Products
                                    </a>
                                </li>
                                @foreach($categories as $category)
                                <li>
                                    <a href="/products?category={{ $category->slug }}" class="flex items-center justify-between {{ request('category') == $category->slug ? 'text-accent font-bold' : 'text-gray-600' }} hover:text-accent">
                                        {{ $category->name }}
                                        <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-500">{{ $category->products_count ?? '' }}</span>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </form>
                    </div>
                </aside>

                <!-- Products Grid -->
                <div class="w-full md:w-3/4">
                    @if($products->count() > 0)
                        <div class="product-grid">
                            @foreach($products as $product)
                            <div class="product-card group">
                                <div class="product-image">
                                    <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}">
                                </div>
                                <div class="product-info">
                                    <p class="text-xs text-accent font-bold uppercase mb-1">{{ $product->category->name }}</p>
                                    <h3 class="font-bold text-lg mb-4">{{ $product->name }}</h3>
                                    <div class="flex justify-between items-center">
                                        <a href="/products/{{ $product->slug }}" class="text-sm font-bold text-primary hover:text-accent">Details <i class="fas fa-chevron-right ml-1"></i></a>
                                        <a href="/contact-us?product={{ $product->slug }}" class="text-xs font-bold border-primary border text-primary px-3 py-1 rounded hover:bg-primary hover:text-white transition">Get Quote</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-12">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="text-center py-20 bg-white rounded-lg shadow-sm">
                            <i class="fas fa-search text-4xl text-gray-200 mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-600">No products found</h3>
                            <p class="text-gray-400">Try adjusting your search or filter.</p>
                            <a href="/products" class="mt-4 inline-block text-primary font-bold">Clear Filters</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
