@extends('layouts.app')

@section('title', 'Akses Laporan Perkembangan')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-400 via-white to-green-400 dark:bg-gradient-to-br dark:from-blue-950 dark:via-gray-800 dark:to-green-900 from-blue-400 py-12 px-4 sm:px-6 lg:px-8 rounded-xl border border-gray-400 border-4">
    <div class="max-w-md w-full space-y-8">
        <!-- Header Section -->
        <div class="text-center">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-green-500 rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2 dark:text-white">
                Laporan Perkembangan Anak
            </h2>
            <p class="text-sm text-gray-600 max-w-sm mx-auto leading-relaxed dark:text-gray-400">
                Masukkan kode akses yang telah diberikan untuk melihat laporan perkembangan dan aktivitas pembelajaran anak Anda
            </p>
        </div>

        <!-- Access Code Form -->
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-lg p-8 border dark:border-gray-700 border-gray-100">
            <form class="space-y-6" action="{{ route('access.check') }}" method="POST">
                @csrf
                
                <!-- Access Code Input -->
                <div>
                    <label for="access_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Kode Akses
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                        </div>
                        <input 
                            id="access_code" 
                            name="access_code" 
                            type="text" 
                            required
                            value="{{ old('access_code') }}"
                            class="block w-full pl-10 pr-3 py-3 border bg-gray-300 dark:bg-gray-600 border-gray-300 rounded-lg text-gray-900 dark:text-white dark:placeholder-gray-400 placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('access_code') border-red-500 @enderror"
                            placeholder="Contoh: ABC123"
                            maxlength="20"
                            autocomplete="off"
                        >
                        @error('access_code')
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        @enderror
                    </div>
                    @error('access_code')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Error Messages -->
                @if ($errors->any() && !$errors->has('access_code'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <p class="text-sm">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Submit Button -->
                <div>
                    <button 
                        type="submit"
                        class="w-full flex justify-center items-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-green-600 hover:from-blue-700 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transform transition duration-200 hover:scale-[1.02] shadow-lg"
                        id="submit-btn"
                    >
                        <span class="submit-text">Lihat Laporan</span>
                        <span class="loading-spinner hidden ml-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Help Section -->
        <div class="bg-blue-50 dark:bg-gray-800 rounded-lg p-6 border border-blue-100">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-blue-900 dark:text-blue-400 mb-2">Butuh Bantuan?</h3>
                    <div class="text-sm text-blue-700 dark:text-blue-300 space-y-2">
                        <p>• Kode akses terdiri dari kombinasi huruf dan angka</p>
                        <p>• Kode akses diberikan oleh terapis/pendidik anak</p>
                        <p>• Pastikan memasukkan kode dengan benar (case-sensitive)</p>
                        <p>• Hubungi terapis jika kode tidak berfungsi</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center">
            <p class="text-xs text-gray-700 dark:text-gray-300">
                Laporan ini bersifat pribadi dan rahasia. Jangan bagikan kode akses kepada orang lain.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitBtn = document.getElementById('submit-btn');
    const submitText = submitBtn.querySelector('.submit-text');
    const loadingSpinner = submitBtn.querySelector('.loading-spinner');
    const accessCodeInput = document.getElementById('access_code');

    // Auto uppercase and format input
    accessCodeInput.addEventListener('input', function() {
        // Convert to uppercase and remove spaces
        let value = this.value.toUpperCase().replace(/\s/g, '');
        
        // Optional: Add formatting (e.g., ABC-123)
        // if (value.length > 3) {
        //     value = value.substring(0, 3) + '-' + value.substring(3);
        // }
        
        this.value = value;
    });

    // Form submission with loading state
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-75');
        submitText.textContent = 'Memverifikasi...';
        loadingSpinner.classList.remove('hidden');
        
        // Reset after 10 seconds if still on page
        setTimeout(() => {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75');
                submitText.textContent = 'Lihat Laporan';
                loadingSpinner.classList.add('hidden');
            }
        }, 10000);
    });

    // Enter key handler for better UX
    accessCodeInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            form.submit();
        }
    });

    // Remove error styling when user starts typing
    accessCodeInput.addEventListener('input', function() {
        this.classList.remove('border-red-500');
        const errorMsg = this.parentNode.parentNode.querySelector('.text-red-600');
        if (errorMsg) {
            errorMsg.style.display = 'none';
        }
    });

    // Focus on input when page loads
    accessCodeInput.focus();
});
</script>

<style>
/* Loading animation */
@keyframes spin {
    to { transform: rotate(360deg); }
}

.animate-spin {
    animation: spin 1s linear infinite;
}

/* Improved focus styles */
input:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Button hover effect */
button:hover {
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

/* Responsive improvements */
@media (max-width: 640px) {
    .max-w-md {
        max-width: calc(100% - 2rem);
    }
}
</style>
@endsection