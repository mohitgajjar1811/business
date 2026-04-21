@extends('layouts.frontend')

@section('title', 'Gallery')

@section('content')
    <div class="bg-primary py-12 text-white">
        <div class="container">
            <h1 class="text-4xl font-bold">Work Gallery</h1>
            <p class="mt-2 opacity-90">Visual showcase of our projects, machinery, and industrial capabilities.</p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            @if($items->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($items as $item)
                    <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                        <div class="relative overflow-hidden aspect-video">
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        @if($item->title)
                        <div class="p-4 bg-white">
                            <h3 class="font-bold text-gray-800 truncate">{{ $item->title }}</h3>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                <div class="mt-12">
                    {{ $items->links() }}
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-lg shadow-sm">
                    <i class="fas fa-images text-4xl text-gray-200 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-600">Gallery is empty</h3>
                    <p class="text-gray-400">Check back later for new updates.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
