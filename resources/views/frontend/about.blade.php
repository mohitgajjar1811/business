@extends('layouts.frontend')

@section('title', 'About Us')

@section('content')
    <section class="section">
        <div class="container">
            <div class="max-w-4xl mx-auto">
                <div class="section-title text-left">
                    <h2>{{ $page->title }}</h2>
                    <span class="ml-0"></span>
                </div>
                
                <div class="prose prose-lg text-gray-700 max-w-none">
                    {!! $page->content !!}
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-primary mb-2">15+</div>
                        <p class="text-gray-500 font-bold uppercase text-sm">Years Experience</p>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-primary mb-2">500+</div>
                        <p class="text-gray-500 font-bold uppercase text-sm">Projects Delivered</p>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-primary mb-2">100%</div>
                        <p class="text-gray-500 font-bold uppercase text-sm">Quality Assurance</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
