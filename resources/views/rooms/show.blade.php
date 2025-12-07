@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-5xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('rooms.index') }}" 
               class="text-indigo-600 hover:text-indigo-800 font-medium inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Ruangan
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-slate-200">
            <!-- Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-blue-500 p-8 text-white">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-sm font-semibold mb-3">
                            {{ $room->code }}
                        </span>
                        <h1 class="text-3xl font-bold mb-2">{{ $room->name }}</h1>
                        <div class="flex items-center space-x-4 text-blue-100">
                            <span><i class="fas fa-map-marker-alt mr-2"></i>{{ $room->location }}</span>
                            <span><i class="fas fa-building mr-2"></i>{{ $room->floor }}</span>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('rooms.edit', $room) }}" 
                           class="px-4 py-2 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-blue-50 transition-colors">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Left Column - Image -->
                    <div class="md:col-span-1">
                        @if($room->image)
                            <img src="{{ Storage::url($room->image) }}" 
                                 alt="{{ $room->name }}" 
                                 class="w-full h-64 object-cover rounded-xl border-2 border-slate-200 shadow-md">
                        @else
                            <div class="w-full h-64 bg-gradient-to-br from-indigo-500 to-blue-500 rounded-xl flex items-center justify-center border-2 border-slate-200 shadow-md">
                                <i class="fas fa-door-open text-white text-6xl opacity-50"></i>
                            </div>
                        @endif

                        <!-- Status Card -->
                        <div class="mt-6 bg-slate-50 rounded-xl p-4 border border-slate-200">
                            <h3 class="text-sm font-semibold text-slate-700 mb-3">
                                <i class="fas fa-info-circle mr-2"></i>Status
                            </h3>
                            @if($room->status === 'available')
                                <span class="inline-flex items-center px-4 py-2 bg-green-100 text-green-700 text-sm font-semibold rounded-lg">
                                    <i class="fas fa-check-circle mr-2"></i>Tersedia
                                </span>
                            @elseif($room->status === 'booked')
                                <span class="inline-flex items-center px-4 py-2 bg-red-100 text-red-700 text-sm font-semibold rounded-lg">
                                    <i class="fas fa-lock mr-2"></i>Terboking
                                </span>
                            @else
                                <span class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-700 text-sm font-semibold rounded-lg">
                                    <i class="fas fa-tools mr-2"></i>Maintenance
                                </span>
                            @endif
                        </div>

                        <!-- Quick Info -->
                        <div class="mt-6 bg-slate-50 rounded-xl p-4 border border-slate-200">
                            <h3 class="text-sm font-semibold text-slate-700 mb-3">
                                <i class="fas fa-chart-bar mr-2"></i>Informasi
                            </h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-600">Kapasitas</span>
                                    <span class="text-sm font-semibold text-slate-800">
                                        <i class="fas fa-users text-indigo-500 mr-1"></i>{{ $room->capacity }} Orang
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-600">Kode</span>
                                    <span class="text-sm font-mono font-semibold text-indigo-600">{{ $room->code }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Details -->
                    <div class="md:col-span-2">
                        <!-- Description -->
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-slate-800 mb-4 flex items-center">
                                <i class="fas fa-align-left text-indigo-600 mr-3"></i>Deskripsi
                            </h2>
                            @if($room->description)
                                <p class="text-slate-700 leading-relaxed">{{ $room->description }}</p>
                            @else
                                <p class="text-slate-400 italic">Tidak ada deskripsi</p>
                            @endif
                        </div>

                        <!-- Facilities -->
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-slate-800 mb-4 flex items-center">
                                <i class="fas fa-tv text-indigo-600 mr-3"></i>Fasilitas
                            </h2>
                            @if($room->facilities)
                                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                                    <p class="text-slate-700 leading-relaxed">{{ $room->facilities }}</p>
                                </div>
                            @else
                                <p class="text-slate-400 italic">Tidak ada informasi fasilitas</p>
                            @endif
                        </div>

                        <!-- Location Details -->
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-slate-800 mb-4 flex items-center">
                                <i class="fas fa-map-marked-alt text-indigo-600 mr-3"></i>Detail Lokasi
                            </h2>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                                    <div class="text-sm text-slate-600 mb-1">Gedung</div>
                                    <div class="text-lg font-semibold text-slate-800">{{ $room->location }}</div>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                                    <div class="text-sm text-slate-600 mb-1">Lantai</div>
                                    <div class="text-lg font-semibold text-slate-800">{{ $room->floor }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Timestamps -->
                        <div class="border-t border-slate-200 pt-6">
                            <div class="grid grid-cols-2 gap-4 text-sm text-slate-600">
                                <div>
                                    <i class="fas fa-calendar-plus text-slate-400 mr-2"></i>
                                    Dibuat: {{ $room->created_at->format('d M Y, H:i') }}
                                </div>
                                <div>
                                    <i class="fas fa-calendar-check text-slate-400 mr-2"></i>
                                    Terakhir diupdate: {{ $room->updated_at->format('d M Y, H:i') }}
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="border-t border-slate-200 mt-6 pt-6">
                            <div class="flex items-center justify-end space-x-3">
                                <form action="{{ route('rooms.destroy', $room) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus ruangan ini? Data yang dihapus tidak dapat dikembalikan!')"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-6 py-2.5 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-colors">
                                        <i class="fas fa-trash mr-2"></i>Hapus Ruangan
                                    </button>
                                </form>
                                <a href="{{ route('rooms.edit', $room) }}" 
                                   class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-blue-500 text-white rounded-lg font-semibold hover:from-indigo-700 hover:to-blue-600 transition-all shadow-md hover:shadow-lg">
                                    <i class="fas fa-edit mr-2"></i>Edit Ruangan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
