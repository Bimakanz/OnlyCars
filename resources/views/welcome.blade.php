@extends('layouts.main')

@section('title', 'Only Cars')

@section ('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Only Cars</title>
</head>
<body>
    <h1 class="text-center"></h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="relative">
                        <img src="images/event.jpg" alt="BMW 5 Series" class="w-full h-60 object-cover">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm p-2 rounded-full">
                            <svg class="w-5 h-5 text-gray-600 hover:text-red-500 cursor-pointer transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-gray-900">Akrobat Mobil Mber</h3>
                            <span class="text-2xl font-bold text-blue-600"></span>
                        </div>
                        <p class="text-gray-600 mb-4">2023 • Akrobat Njier • 15,000 Orang</p>  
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

                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="relative">
                        <img src="images/sunmorikita.jpg" alt="BMW 5 Series" class="w-full h-60 object-cover">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm p-2 rounded-full">
                            <svg class="w-5 h-5 text-gray-600 hover:text-red-500 cursor-pointer transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-gray-900">Event Kebersamaan Komunitas</h3>
                            <span class="text-2xl font-bold text-blue-600"></span>
                        </div>
                        <p class="text-gray-600 mb-4">2023 • Sunmori Kita • 15,000 Orang</p>  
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

                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="relative">
                        <img src="images/bmw5.jpg" alt="BMW 5 Series" class="w-full h-60 object-cover">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm p-2 rounded-full">
                            <svg class="w-5 h-5 text-gray-600 hover:text-red-500 cursor-pointer transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-gray-900">BMW 5 </h3>
                            <span class="text-2xl font-bold text-blue-600">$150.000</span>
                        </div>
                        <p class="text-gray-600 mb-4">2023 • Murah Bgt Asli • 15,000 Orang</p>  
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
                <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4"> Event OnlyCars</h1>
            <div class="bg-white rounded-lg shadow-md p-10 m-10 ">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Kebersamaan Komunitas</h2>
                <p class="text-gray-600">OnlyCars adalah komunitas pecinta otomotif yang menghubungkan para penggemar mobil dari berbagai latar belakang. Kami berbagi cerita, tips, modifikasi, event, dan segala hal yang berhubungan dengan dunia otomotif—mulai dari mobil klasik, sport, hingga kendaraan masa depan.</p>
            </div>
        </div>
    </main>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Jual Beli OnlyCars</h1>
            <div class="bg-white rounded-lg shadow-md p-10 m-10 ">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Jubel Mobil</h2>
                <p class="text-gray-600">OnlyCars adalah komunitas pecinta otomotif yang menghubungkan para penggemar mobil dari berbagai latar belakang. Kami berbagi cerita, tips, modifikasi, event, dan segala hal yang berhubungan dengan dunia otomotif—mulai dari mobil klasik, sport, hingga kendaraan masa depan.</p>
            </div>
        </div>
    </main>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Merchandise OnlyCars</h1>
            <div class="bg-white rounded-lg shadow-md p-10 m-10 ">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Jual Merchandise</h2>
                <p class="text-gray-600">OnlyCars adalah komunitas pecinta otomotif yang menghubungkan para penggemar mobil dari berbagai latar belakang. Kami berbagi cerita, tips, modifikasi, event, dan segala hal yang berhubungan dengan dunia otomotif—mulai dari mobil klasik, sport, hingga kendaraan masa depan.</p>
            </div>
        </div>
    </main>
</body>
</html>
@endsection
