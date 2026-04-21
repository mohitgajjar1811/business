@extends('layouts.frontend')

@section('title', 'Contact Us')

@section('content')
    <div class="bg-primary py-12 text-white">
        <div class="container text-center">
            <h1 class="text-4xl font-bold">Contact Us</h1>
            <p class="mt-2 opacity-90">Have a question or need a quote? Reach out to us today.</p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Contact Info -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white p-8 rounded-lg shadow-sm h-full border">
                        <h3 class="text-2xl font-bold mb-8 text-primary">Get In Touch</h3>
                        
                        <div class="space-y-8">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary text-xl shrink-0">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-gray-800">Our Office</h4>
                                    <p class="text-gray-600 mt-1">GIDC Industrial Estate, Rajkot, Gujarat, India</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary text-xl shrink-0">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-gray-800">Phone Number</h4>
                                    <p class="text-gray-600 mt-1">+91 98765 43210</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary text-xl shrink-0">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-gray-800">Email Address</h4>
                                    <p class="text-gray-600 mt-1">info@royalengimech.com</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary text-xl shrink-0">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-gray-800">Working Hours</h4>
                                    <p class="text-gray-600 mt-1">Mon - Sat: 9:00 AM - 6:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white p-8 rounded-lg shadow-sm border">
                        <h3 class="text-2xl font-bold mb-6">Send Us a Message</h3>
                        
                        @if(session('success'))
                            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('inquiry.store') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="name" class="block text-gray-700 font-bold mb-2 text-sm uppercase">Full Name</label>
                                    <input type="text" name="name" id="name" class="w-full p-3 border-gray-300 rounded focus:ring-primary focus:border-primary shadow-sm" placeholder="John Doe" required>
                                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-gray-700 font-bold mb-2 text-sm uppercase">Email Address</label>
                                    <input type="email" name="email" id="email" class="w-full p-3 border-gray-300 rounded focus:ring-primary focus:border-primary shadow-sm" placeholder="john@example.com" required>
                                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="mb-6">
                                <label for="subject" class="block text-gray-700 font-bold mb-2 text-sm uppercase">Subject</label>
                                <input type="text" name="subject" id="subject" class="w-full p-3 border-gray-300 rounded focus:ring-primary focus:border-primary shadow-sm" value="{{ request('product') ? 'Inquiry for Product: ' . request('product') : '' }}" placeholder="How can we help you?" required>
                                @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="mb-8">
                                <label for="message" class="block text-gray-700 font-bold mb-2 text-sm uppercase">Your Message</label>
                                <textarea name="message" id="message" rows="6" class="w-full p-3 border-gray-300 rounded focus:ring-primary focus:border-primary shadow-sm" placeholder="Detailed description of your requirement..." required></textarea>
                                @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="w-full bg-primary text-white font-bold py-4 px-6 rounded hover:bg-primary-dark transition shadow-lg">
                                SEND MESSAGE <i class="fas fa-paper-plane ml-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="h-96 w-full bg-gray-200">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d118147.64106362573!2d70.730335012574!3d22.273656910998633!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959c908d0027473%3A0xc074ee9e1c2afb84!2sRajkot%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1682051245000!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>
@endsection
