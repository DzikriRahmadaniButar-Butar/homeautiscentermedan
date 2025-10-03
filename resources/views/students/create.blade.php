@extends('layouts.app')

@section('title', 'Tambah Siswa Baru')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 shadow rounded-xl p-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Tambah Siswa Baru</h2>

    {{-- Display Success/Error Messages --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Create Student --}}
    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        {{-- Nama Siswa --}}
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Siswa <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name"
                value="{{ old('name') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                placeholder="Masukkan nama siswa">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Usia --}}
        <div class="mb-4">
            <label for="age" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Usia <span class="text-red-500">*</span></label>
            <input type="number" name="age" id="age"
                value="{{ old('age') }}"
                min="1" max="25"
                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                placeholder="Masukkan usia siswa">
            @error('age')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nama Orang Tua --}}
        <div class="mb-4">
            <label for="parent_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Orang Tua <span class="text-red-500">*</span></label>
            <input type="text" name="parent_name" id="parent_name"
                value="{{ old('parent_name') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                placeholder="Masukkan nama orang tua">
            @error('parent_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Alamat --}}
        <div class="mb-4">
            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat <span class="text-red-500">*</span></label>
            <textarea name="address" id="address" rows="3"
                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                placeholder="Masukkan alamat lengkap">{{ old('address') }}</textarea>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Masukkan alamat lengkap siswa</p>
            @error('address')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kode Akses --}}
        <div class="mb-4">
            <label for="access_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kode Akses <span class="text-red-500">*</span></label>
            <input type="text" name="access_code" id="access_code"
                value="{{ old('access_code') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                placeholder="Masukkan kode akses unik">
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kode akses harus unik dan akan digunakan untuk login siswa</p>
            @error('access_code')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Info Required Fields --}}
        <div class="mb-6 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
            <p class="text-sm text-blue-700 dark:text-blue-300">
                <span class="font-medium">Info:</span> Field yang ditandai dengan <span class="text-red-500">*</span> wajib diisi.
            </p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-between mt-6">
            <a href="{{ route('students.index') }}"
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition duration-200">
                Batal
            </a>
            <button type="submit"
                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-200">
                Simpan Siswa
            </button>
        </div>
    </form>
</div>

{{-- Script untuk validasi form --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    // Form validation before submit
    form.addEventListener('submit', function(e) {
        const requiredFields = ['name', 'age', 'parent_name', 'address', 'access_code'];
        let isValid = true;

        requiredFields.forEach(fieldName => {
            const field = document.querySelector(`[name="${fieldName}"]`);
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('border-red-500');
            } else {
                field.classList.remove('border-red-500');
            }
        });

        // Validate age range
        const ageField = document.querySelector('[name="age"]');
        const ageValue = parseInt(ageField.value);
        if (ageValue < 1 || ageValue > 25) {
            isValid = false;
            ageField.classList.add('border-red-500');
        }

        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi dengan benar.');
        }
    });

    // Real-time validation untuk menghilangkan error styling
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('border-red-500');
            }
        });
    });
});
</script>
@endsection