<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('General Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-sm">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <h3 class="text-lg font-semibold mb-4 text-indigo-600">Company Information</h3>
                                <div class="mb-4">
                                    <label for="site_name" class="block text-gray-700 font-bold mb-1">Company Name</label>
                                    <input type="text" name="site_name" id="site_name" class="w-full border-gray-300 rounded shadow-sm" value="{{ $settings['site_name'] ?? '' }}">
                                </div>
                                <div class="mb-4">
                                    <label for="footer_about" class="block text-gray-700 font-bold mb-1">Footer Short Bio</label>
                                    <textarea name="footer_about" id="footer_about" rows="3" class="w-full border-gray-300 rounded shadow-sm">{{ $settings['footer_about'] ?? '' }}</textarea>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-semibold mb-4 text-indigo-600">Contact Details</h3>
                                <div class="mb-4">
                                    <label for="email" class="block text-gray-700 font-bold mb-1">Contact Email</label>
                                    <input type="email" name="email" id="email" class="w-full border-gray-300 rounded shadow-sm" value="{{ $settings['email'] ?? '' }}">
                                </div>
                                <div class="mb-4">
                                    <label for="phone" class="block text-gray-700 font-bold mb-1">Contact Phone</label>
                                    <input type="text" name="phone" id="phone" class="w-full border-gray-300 rounded shadow-sm" value="{{ $settings['phone'] ?? '' }}">
                                </div>
                                <div class="mb-4">
                                    <label for="address" class="block text-gray-700 font-bold mb-1">Office Address</label>
                                    <textarea name="address" id="address" rows="3" class="w-full border-gray-300 rounded shadow-sm">{{ $settings['address'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline transition">
                                Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
