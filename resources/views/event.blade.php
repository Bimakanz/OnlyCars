@extends('layouts.main')

@section('title', 'Only Cars')

@section ('content')
<body>
    @foreach ( $event as $e)
    <h1 class="text-center"></h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="relative">
                        <img src="{{ asset('storage/'.$c->gambar_mobil) }}" alt="BMW 5 Series" class="w-full h-60 object-cover">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm p-2 rounded-full">
                            <svg class="w-5 h-5 text-gray-600 hover:text-red-500 cursor-pointer transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-gray-900">>{{ $e ['nama_event'] }}</h3>
                            <span class="text-2xl font-bold text-blue-600"></span>
                        </div>
                        <p class="text-gray-600 mb-4">{{ $e ['tahun_event'] }} • {{ $e ['tempat_event'] }}</p>  
                        <div class="flex gap-3">
                            <button class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-200" action>
                                View Details
                            </button>
                            <button class="px-4 py-2 border-2 border-gray-300 rounded-lg hover:border-blue-600 hover:text-blue-600 transition-colors duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach ( $event as $e)
                </div>
                @endsection
</body>
</html>
