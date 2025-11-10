@extends('layouts.main')

@section('title', 'Only Cars')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach ($cars as $c)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="relative">
                <img src="{{ asset('storage/'.$c->mobil_images) }}" 
                     alt="{{ $c->nama_cars }}" 
                     class="w-full h-60 object-cover">
            </div>
            <div class="p-6">
                <div class="flex justify-between items-start mb-3">
                    <h3 class="text-xl font-bold text-gray-900">{{ $c->nama_cars }}</h3>
                    <span class="text-2xl font-bold text-blue-600">${{ $c->harga_cars }}</span>
                </div>
                <p class="text-gray-600 mb-4">
                    {{ $c->nama_cars }} • KM {{ $c->km_cars }}
                </p>
                <div class="flex gap-3">
                    <a href="{{ route('cars.show', $c->id) }}" 
                       class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-200">
                        View Details
                    </a>
                    <button class="px-4 py-2 border-2 border-gray-300 rounded-lg hover:border-blue-600 hover:text-blue-600 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
