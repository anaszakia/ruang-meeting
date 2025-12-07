<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="refresh" content="300">

        <title>Meeting Room Booking System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <!-- Font Awesome for Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
            
            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            @keyframes pulse {
                0%, 100% {
                    opacity: 1;
                }
                50% {
                    opacity: 0.5;
                }
            }
            
            .animate-slide-in {
                animation: slideIn 0.5s ease-out forwards;
            }
            
            .status-dot {
                animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }
        </style>
    </head>
    <body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen">
        
        <!-- Header -->
        <header class="bg-white/80 backdrop-blur-lg shadow-lg border-b border-slate-200/50 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-br from-indigo-600 to-blue-600 p-3 rounded-xl shadow-lg transform hover:scale-105 transition-transform">
                            <i class="fas fa-door-open text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-blue-600 bg-clip-text text-transparent">Meeting Room Booking System</h1>
                            <p class="text-xs text-slate-500" id="current-time">{{ date('l, d F Y - H:i') }} WIB</p>
                        </div>
                    </div>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-6 py-6">
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 p-5 border-l-4 border-indigo-600 transform hover:-translate-y-1 animate-slide-in">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 font-medium">Total Ruangan</p>
                            <p class="text-3xl font-bold text-slate-800">{{ $totalRooms }}</p>
                        </div>
                        <div class="bg-indigo-100 p-3 rounded-lg">
                            <i class="fas fa-door-open text-indigo-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 p-5 border-l-4 border-green-600 transform hover:-translate-y-1 animate-slide-in" style="animation-delay: 0.1s">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 font-medium">Tersedia</p>
                            <p class="text-3xl font-bold text-green-600">{{ $availableRooms }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 p-5 border-l-4 border-red-600 transform hover:-translate-y-1 animate-slide-in" style="animation-delay: 0.2s">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 font-medium">Terboking</p>
                            <p class="text-3xl font-bold text-red-600">{{ $bookedRooms }}</p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-lg">
                            <i class="fas fa-calendar-check text-red-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Daftar Ruangan -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-200 bg-gradient-to-r from-indigo-600 via-indigo-600 to-blue-600">
                        <h2 class="text-lg font-bold text-white flex items-center">
                            <i class="fas fa-list mr-2"></i>Daftar Ruangan
                        </h2>
                    </div>
                    <div class="p-6 max-h-[600px] overflow-y-auto">
                        <div class="space-y-4">
                            @forelse($rooms as $room)
                                <div class="border-2 border-slate-200 rounded-xl p-5 hover:border-indigo-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 bg-gradient-to-br from-white to-slate-50">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1">
                                            <h3 class="text-lg font-bold text-slate-800">{{ $room->name }}</h3>
                                            <p class="text-sm text-slate-600 mt-1">
                                                <i class="fas fa-map-marker-alt text-indigo-600 mr-1"></i>
                                                {{ $room->location }} - {{ $room->floor }}
                                            </p>
                                        </div>
                                        @if($room->status === 'available')
                                            <span class="px-3 py-1.5 bg-gradient-to-r from-green-500 to-emerald-500 text-white text-xs font-bold rounded-full shadow-md flex items-center space-x-1">
                                                <span class="w-2 h-2 bg-white rounded-full status-dot"></span>
                                                <span>TERSEDIA</span>
                                            </span>
                                        @elseif($room->status === 'booked')
                                            <span class="px-3 py-1.5 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-bold rounded-full shadow-md flex items-center space-x-1">
                                                <span class="w-2 h-2 bg-white rounded-full"></span>
                                                <span>TERBOKING</span>
                                            </span>
                                        @else
                                            <span class="px-3 py-1.5 bg-gradient-to-r from-yellow-500 to-orange-500 text-white text-xs font-bold rounded-full shadow-md flex items-center space-x-1">
                                                <i class="fas fa-tools text-xs"></i>
                                                <span>MAINTENANCE</span>
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="flex items-center space-x-4 text-sm text-slate-600 mb-3">
                                        <span class="flex items-center">
                                            <i class="fas fa-users mr-2 text-indigo-600"></i>{{ $room->capacity }} Orang
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-hashtag mr-2 text-indigo-600"></i>{{ $room->code }}
                                        </span>
                                    </div>
                                    
                                    <p class="text-sm text-slate-600 mb-3">
                                        <i class="fas fa-tv mr-2 text-indigo-600"></i>
                                        {{ Str::limit($room->facilities, 50) ?: 'Fasilitas lengkap' }}
                                    </p>
                                    
                                    @if($room->status === 'available')
                                        @auth
                                            <button class="w-full px-4 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl text-sm font-bold hover:from-indigo-700 hover:to-blue-700 transition-all shadow-md hover:shadow-lg transform hover:scale-105">
                                                <i class="fas fa-calendar-plus mr-2"></i>Booking Sekarang
                                            </button>
                                        @else
                                            <a href="{{ route('login') }}" class="block text-center w-full px-4 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl text-sm font-bold hover:from-indigo-700 hover:to-blue-700 transition-all shadow-md hover:shadow-lg transform hover:scale-105">
                                                <i class="fas fa-calendar-plus mr-2"></i>Booking Sekarang
                                            </a>
                                        @endauth
                                    @else
                                        <button class="w-full px-4 py-3 bg-gradient-to-r from-slate-300 to-slate-400 text-slate-600 rounded-xl text-sm font-bold cursor-not-allowed opacity-75" disabled>
                                            <i class="fas fa-lock mr-2"></i>Tidak Tersedia
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <i class="fas fa-inbox text-5xl text-slate-300 mb-3"></i>
                                    <p class="text-slate-500">Belum ada ruangan tersedia</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Jadwal Booking Hari Ini -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-200 bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600">
                        <h2 class="text-lg font-bold text-white flex items-center">
                            <i class="fas fa-calendar-day mr-2"></i>Jadwal Hari Ini - {{ date('d F Y') }}
                        </h2>
                    </div>
                    <div class="p-6 max-h-[600px] overflow-y-auto">
                        <div class="space-y-3">
                            <!-- Sample Schedule - Nanti akan diintegrasikan dengan booking system -->
                            <div class="bg-gradient-to-br from-slate-50 to-blue-50 border-2 border-slate-200 rounded-xl p-5 hover:border-indigo-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                                <div class="flex items-start justify-between mb-2">
                                    <div>
                                        <p class="text-sm font-semibold text-indigo-600">09:00 - 11:00 WIB</p>
                                        <p class="text-base font-bold text-slate-800 mt-1">Ruang Meeting A</p>
                                    </div>
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded">
                                        BERLANGSUNG
                                    </span>
                                </div>
                                <p class="text-sm text-slate-600">Rapat Tim Marketing</p>
                                <p class="text-xs text-slate-500 mt-1">PIC: John Doe</p>
                            </div>
                            
                            <div class="bg-gradient-to-br from-slate-50 to-purple-50 border-2 border-slate-200 rounded-xl p-5 hover:border-indigo-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                                <div class="flex items-start justify-between mb-2">
                                    <div>
                                        <p class="text-sm font-semibold text-indigo-600">13:00 - 15:00 WIB</p>
                                        <p class="text-base font-bold text-slate-800 mt-1">Ruang Meeting B</p>
                                    </div>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded">
                                        AKAN DATANG
                                    </span>
                                </div>
                                <p class="text-sm text-slate-600">Training Karyawan Baru</p>
                                <p class="text-xs text-slate-500 mt-1">PIC: Jane Smith</p>
                            </div>
                            
                            <div class="bg-gradient-to-br from-slate-50 to-indigo-50 border-2 border-slate-200 rounded-xl p-5 hover:border-indigo-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                                <div class="flex items-start justify-between mb-2">
                                    <div>
                                        <p class="text-sm font-semibold text-indigo-600">15:30 - 17:00 WIB</p>
                                        <p class="text-base font-bold text-slate-800 mt-1">Ruang Meeting C</p>
                                    </div>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded">
                                        AKAN DATANG
                                    </span>
                                </div>
                                <p class="text-sm text-slate-600">Review Project Q4</p>
                                <p class="text-xs text-slate-500 mt-1">PIC: Mike Johnson</p>
                            </div>

                            <div class="text-center py-6 border-t border-slate-200 mt-4">
                                <p class="text-sm text-slate-500">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Data jadwal akan terintegrasi dengan sistem booking
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 mt-8">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <p class="text-center text-sm text-slate-600">
                    &copy; {{ date('Y') }} Meeting Room Booking System. All rights reserved.
                </p>
            </div>
        </footer>

        <script>
            // Auto refresh setiap 5 menit untuk update status real-time
            setInterval(function() {
                location.reload();
            }, 300000);
            
            // Update waktu real-time
            function updateTime() {
                const now = new Date();
                const options = { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                };
                const timeString = now.toLocaleDateString('id-ID', options);
                const timeElement = document.getElementById('current-time');
                if(timeElement) {
                    timeElement.textContent = timeString + ' WIB';
                }
            }
            
            // Update setiap detik
            setInterval(updateTime, 1000);
            updateTime();
        </script>
    </body>
</html>
