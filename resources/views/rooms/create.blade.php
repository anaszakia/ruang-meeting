@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('rooms.index') }}" 
               class="text-indigo-600 hover:text-indigo-800 font-medium inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Ruangan
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8 border border-slate-200">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-slate-800">
                    <i class="fas fa-plus-circle text-indigo-600 mr-2"></i>Tambah Ruang Meeting
                </h1>
                <p class="text-slate-600 mt-1">Lengkapi form di bawah untuk menambahkan ruangan baru</p>
            </div>

            <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Ruangan -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-door-open text-indigo-500 mr-1"></i>Nama Ruangan
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name') }}"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('name') border-red-500 @enderror"
                               placeholder="Contoh: Meeting Room A"
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kode Ruangan -->
                    <div>
                        <label for="code" class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-barcode text-indigo-500 mr-1"></i>Kode Ruangan
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="code" 
                               id="code" 
                               value="{{ old('code') }}"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('code') border-red-500 @enderror"
                               placeholder="Contoh: ROOM-A-001"
                               required>
                        @error('code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Lokasi -->
                    <div>
                        <label for="location" class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-map-marker-alt text-indigo-500 mr-1"></i>Lokasi
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="location" 
                               id="location" 
                               value="{{ old('location') }}"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('location') border-red-500 @enderror"
                               placeholder="Contoh: Gedung Utama"
                               required>
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Lantai -->
                    <div>
                        <label for="floor" class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-building text-indigo-500 mr-1"></i>Lantai
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="floor" 
                               id="floor" 
                               value="{{ old('floor') }}"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('floor') border-red-500 @enderror"
                               placeholder="Contoh: Lantai 1"
                               required>
                        @error('floor')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kapasitas -->
                    <div>
                        <label for="capacity" class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-users text-indigo-500 mr-1"></i>Kapasitas
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="capacity" 
                               id="capacity" 
                               value="{{ old('capacity') }}"
                               min="1"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('capacity') border-red-500 @enderror"
                               placeholder="Jumlah orang"
                               required>
                        @error('capacity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-info-circle text-indigo-500 mr-1"></i>Status
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="status" 
                                id="status" 
                                class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('status') border-red-500 @enderror"
                                required>
                            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="booked" {{ old('status') == 'booked' ? 'selected' : '' }}>Terboking</option>
                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fasilitas -->
                    <div class="md:col-span-2">
                        <label for="facilities" class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-tv text-indigo-500 mr-1"></i>Fasilitas
                        </label>
                        <textarea name="facilities" 
                                  id="facilities" 
                                  rows="3"
                                  class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('facilities') border-red-500 @enderror"
                                  placeholder="Contoh: Proyektor, Whiteboard, AC, Sound System">{{ old('facilities') }}</textarea>
                        @error('facilities')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-align-left text-indigo-500 mr-1"></i>Deskripsi
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4"
                                  class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('description') border-red-500 @enderror"
                                  placeholder="Deskripsi lengkap ruangan...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image -->
                    <div class="md:col-span-2">
                        <label for="image" class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-image text-indigo-500 mr-1"></i>Gambar Ruangan
                        </label>
                        <input type="file" 
                               name="image" 
                               id="image" 
                               accept="image/*"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('image') border-red-500 @enderror">
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-slate-500">Format: JPG, PNG, GIF. Maksimal 2MB</p>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-slate-200">
                    <a href="{{ route('rooms.index') }}" 
                       class="px-6 py-2.5 bg-slate-200 text-slate-700 rounded-lg font-semibold hover:bg-slate-300 transition-colors">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-blue-500 text-white rounded-lg font-semibold hover:from-indigo-700 hover:to-blue-600 transition-all shadow-md hover:shadow-lg">
                        <i class="fas fa-save mr-2"></i>Simpan Ruangan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
