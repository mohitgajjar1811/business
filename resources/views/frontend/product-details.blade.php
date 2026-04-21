@extends('layouts.frontend')

@section('title', $product->name)

@section('content')
    <div class="bg-gray-100 py-6 border-b">
        <div class="container">
            <nav class="text-sm text-gray-500">
                <a href="/" class="hover:text-primary">Home</a> <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="/products" class="hover:text-primary">Products</a> <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-800">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="flex flex-col md:flex-row gap-12">
                <!-- Product Images -->
                <div class="w-full md:w-1/2">
                    <div class="bg-white p-4 rounded-lg shadow-sm border mb-4">
                        <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}" class="w-full h-auto rounded">
                    </div>
                    @if($product->productImages->count() > 0)
                    <div class="grid grid-cols-4 gap-4">
                        @foreach($product->productImages as $image)
                        <div class="bg-white p-2 rounded border cursor-pointer hover:border-primary transition">
                            <img src="{{ asset('storage/' . $image->image_path) }}" class="w-full h-20 object-cover rounded">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Product Content -->
                <div class="w-full md:w-1/2">
                    <p class="text-accent font-bold uppercase text-sm mb-2">{{ $product->category->name }}</p>
                    <h1 class="text-4xl font-bold mb-4 text-primary-dark">{{ $product->name }}</h1>
                    
                    <div class="prose text-gray-700 mb-8 pb-8 border-b">
                        <p class="text-lg leading-relaxed">{{ $product->description }}</p>
                    </div>

                    @if($product->features)
                    <div class="mb-8">
                        <h3 class="text-xl font-bold mb-4 text-primary">Key Features</h3>
                        <ul class="space-y-2">
                            @foreach(explode("\n", $product->features) as $feature)
                                @if(trim($feature))
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                    <span class="text-gray-700">{{ $feature }}</span>
                                </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="flex gap-4">
                        <a href="/contact-us?product={{ $product->slug }}" class="btn btn-primary flex-1 text-center py-4">Inquiry / Get Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if($related_products->count() > 0)
    <section class="section bg-secondary">
        <div class="container">
            <div class="section-title">
                <h2>Related Products</h2>
                <span></span>
            </div>
            <div class="product-grid">
                @foreach($related_products as $related)
                <div class="product-card group">
                    <div class="product-image">
                        <img src="{{ asset('storage/' . $related->main_image) }}" alt="{{ $related->name }}">
                    </div>
                    <div class="product-info">
                        <p class="text-xs text-accent font-bold uppercase mb-1">{{ $related->category->name }}</p>
                        <h3 class="font-bold text-lg mb-4">{{ $related->name }}</h3>
                        <a href="/products/{{ $related->slug }}" class="text-sm font-bold text-primary hover:text-accent">Details <i class="fas fa-chevron-right ml-1"></i></a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
