<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Inquiry Details') }}
            </h2>
            <a href="{{ route('admin.inquiries.index') }}" class="text-gray-600 hover:text-gray-900">Back to List</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pb-6 border-b">
                        <div>
                            <p class="text-sm font-bold text-gray-500 uppercase tracking-wide">From</p>
                            <p class="text-lg font-medium">{{ $inquiry->name }}</p>
                            <p class="text-gray-600">{{ $inquiry->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-500 uppercase tracking-wide">Date Received</p>
                            <p class="text-lg font-medium">{{ $inquiry->created_at->format('F d, Y H:i A') }}</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <p class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-1">Subject</p>
                        <p class="text-xl font-semibold">{{ $inquiry->subject }}</p>
                    </div>

                    <div class="mb-8 p-4 bg-gray-50 rounded-lg border">
                        <p class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-2 border-b pb-1">Message</p>
                        <div class="text-gray-800 whitespace-pre-wrap leading-relaxed">
                            {{ $inquiry->message }}
                        </div>
                    </div>

                    <div class="flex space-x-4">
                        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Delete Inquiry
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
