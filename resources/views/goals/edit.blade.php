@extends('layouts.app')

@section('title', 'Edit Goal')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 shadow rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Goal</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                Terakhir diperbarui: {{ $goal->updated_at->format('d M Y, H:i') }}
            </p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100">
                ID: {{ $goal->id }}
            </span>
        </div>
    </div>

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

    {{-- Form Edit goal --}}
    <form action="{{ route('goals.update', $goal) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Left Column --}}
            <div class="space-y-4">
                {{-- Pilih Siswa --}}
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Pilih Siswa <span class="text-red-500">*</span>
                    </label>
                    <select name="student_id" id="student_id"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" 
                                {{ (old('student_id', $goal->student_id) == $student->id) ? 'selected' : '' }}>
                                {{ $student->name }} ({{ $student->access_code }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Siswa yang akan mengikuti goal ini</p>
                    @error('student_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Judul goal --}}
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Judul Goal <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title"
                        value="{{ old('title', $goal->title) }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Masukkan judul goal">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Contoh: Goal Literasi Dasar, Keterampilan Sosial, dll.</p>
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Right Column --}}
            <div class="space-y-4">
                {{-- Current Student Info --}}
                <div id="current-student" class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                    <h4 class="font-medium text-green-900 dark:text-green-300 mb-2">Siswa Saat Ini:</h4>
                    <div class="text-sm text-green-800 dark:text-green-400">
                        <p><strong>Nama:</strong> {{ $goal->student->name }}</p>
                        <p><strong>Kode Akses:</strong> {{ $goal->student->access_code }}</p>
                        @if(isset($goal->student->age))
                            <p><strong>Usia:</strong> {{ $goal->student->age }} tahun</p>
                        @endif
                        @if(isset($goal->student->parent_name))
                            <p><strong>Orang Tua:</strong> {{ $goal->student->parent_name }}</p>
                        @endif
                    </div>
                </div>

                {{-- Preview Siswa Terpilih (untuk perubahan) --}}
                <div id="student-preview" class="hidden bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <h4 class="font-medium text-blue-900 dark:text-blue-300 mb-2">Siswa yang Akan Dipilih:</h4>
                    <div id="student-info" class="text-sm text-blue-800 dark:text-blue-400">
                        <!-- Student info will be populated by JavaScript -->
                    </div>
                </div>

                {{-- Quick Title Suggestions --}}
                <div class="bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 dark:text-gray-300 mb-2">Saran Judul Goal:</h4>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="title-suggestion px-3 py-1 bg-blue-100 hover:bg-blue-200 dark:bg-blue-800 dark:hover:bg-blue-700 text-blue-800 dark:text-blue-200 text-xs rounded-full transition duration-200">
                            Goal Literasi Dasar
                        </button>
                        <button type="button" class="title-suggestion px-3 py-1 bg-green-100 hover:bg-green-200 dark:bg-green-800 dark:hover:bg-green-700 text-green-800 dark:text-green-200 text-xs rounded-full transition duration-200">
                            Keterampilan Sosial
                        </button>
                        <button type="button" class="title-suggestion px-3 py-1 bg-purple-100 hover:bg-purple-200 dark:bg-purple-800 dark:hover:bg-purple-700 text-purple-800 dark:text-purple-200 text-xs rounded-full transition duration-200">
                            Komunikasi Efektif
                        </button>
                        <button type="button" class="title-suggestion px-3 py-1 bg-yellow-100 hover:bg-yellow-200 dark:bg-yellow-800 dark:hover:bg-yellow-700 text-yellow-800 dark:text-yellow-200 text-xs rounded-full transition duration-200">
                            Kemandirian Harian
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Full Width Fields --}}
        <div class="mt-6 space-y-4">
            {{-- Deskripsi goal --}}
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Deskripsi Goal <span class="text-red-500">*</span>
                </label>
                <textarea name="description" id="description" rows="5"
                    class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Jelaskan tujuan, metode, dan gambaran umum goal ini...">{{ old('description', $goal->description) }}</textarea>
                <div class="flex justify-between mt-1">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jelaskan secara detail tentang goal yang akan dijalankan</p>
                    <span id="description-count" class="text-sm text-gray-500 dark:text-gray-400">0 karakter</span>
                </div>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Target Jangka Pendek --}}
            <div>
                <label for="short_term_goals" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Target Jangka Pendek <span class="text-red-500">*</span>
                </label>
                <textarea name="short_term_goals" id="short_term_goals" rows="4"
                    class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Tuliskan target-target yang ingin dicapai dalam jangka pendek (1-3 bulan)...">{{ old('short_term_goals', $goal->short_term_goals) }}</textarea>
                <div class="flex justify-between mt-1">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Sebutkan target spesifik yang dapat diukur dalam 1-3 bulan ke depan</p>
                    <span id="goals-count" class="text-sm text-gray-500 dark:text-gray-400">0 karakter</span>
                </div>
                @error('short_term_goals')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Goal Statistics (Read-only info) --}}
        @if($goal->activities && $goal->activities->count() > 0)
        <div class="mt-6 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-yellow-700 dark:text-yellow-300">
                        <span class="font-medium">Perhatian:</span> Goal ini sudah memiliki {{ $goal->activities->count() }} aktivitas terkait.
                    </p>
                    <p class="text-sm text-yellow-600 dark:text-yellow-400 mt-1">
                        Perubahan pada goal dapat mempengaruhi aktivitas yang sudah ada.
                    </p>
                </div>
            </div>
        </div>
        @endif

        {{-- Info Required Fields --}}
        <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-blue-700 dark:text-blue-300">
                        <span class="font-medium">Informasi Penting:</span>
                    </p>
                    <ul class="text-sm text-blue-600 dark:text-blue-400 mt-1 space-y-1">
                        <li>• Field yang ditandai dengan <span class="text-red-500">*</span> wajib diisi</li>
                        <li>• Perubahan akan disimpan dengan timestamp saat ini</li>
                        <li>• Pastikan data sudah benar sebelum menyimpan</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row justify-between gap-4 mt-8">
            <div class="flex gap-3">
                <a href="{{ route('goals.index') }}"
                    class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition duration-200 text-center">
                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar
                </a>
                
                <a href="{{ route('goals.show', $goal) }}"
                    class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg transition duration-200 text-center">
                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Lihat Detail
                </a>
            </div>
            
            <div class="flex gap-3">
                <button type="button" id="reset-form" 
                    class="px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition duration-200">
                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Reset
                </button>
                
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-200">
                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Update Goal
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Script untuk interaktivitas --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const studentSelect = document.getElementById('student_id');
    const currentStudentDiv = document.getElementById('current-student');
    const studentPreview = document.getElementById('student-preview');
    const studentInfo = document.getElementById('student-info');
    const titleInput = document.getElementById('title');
    const descriptionTextarea = document.getElementById('description');
    const goalsTextarea = document.getElementById('short_term_goals');
    const titleSuggestions = document.querySelectorAll('.title-suggestion');
    const resetBtn = document.getElementById('reset-form');
    
    // Store original values for reset functionality
    const originalValues = {
        student_id: '{{ $goal->student_id }}',
        title: '{{ addslashes($goal->title) }}',
        description: `{{ addslashes($goal->description) }}`,
        short_term_goals: `{{ addslashes($goal->short_term_goals) }}`
    };
    
    // Sample student data (in real app, this would come from server)
    const studentsData = {
        @foreach($students ?? [] as $student)
        '{{ $student->id }}': {
            name: '{{ $student->name }}',
            age: '{{ $student->age ?? 'N/A' }}',
            parent_name: '{{ $student->parent_name ?? 'N/A' }}',
            access_code: '{{ $student->access_code }}'
        },
        @endforeach
    };

    // Show student preview when selected (only if different from current)
    studentSelect.addEventListener('change', function() {
        const studentId = this.value;
        const currentStudentId = originalValues.student_id;
        
        if (studentId && studentId !== currentStudentId && studentsData[studentId]) {
            const student = studentsData[studentId];
            studentInfo.innerHTML = `
                <p><strong>Nama:</strong> ${student.name}</p>
                <p><strong>Usia:</strong> ${student.age} tahun</p>
                <p><strong>Orang Tua:</strong> ${student.parent_name}</p>
                <p><strong>Kode Akses:</strong> ${student.access_code}</p>
            `;
            studentPreview.classList.remove('hidden');
            currentStudentDiv.classList.add('opacity-50');
        } else {
            studentPreview.classList.add('hidden');
            currentStudentDiv.classList.remove('opacity-50');
        }
    });

    // Title suggestions
    titleSuggestions.forEach(button => {
        button.addEventListener('click', function() {
            titleInput.value = this.textContent.trim();
            titleInput.focus();
        });
    });

    // Character counter for textareas
    function updateCharCount(textarea, countElement) {
        countElement.textContent = textarea.value.length + ' karakter';
    }

    descriptionTextarea.addEventListener('input', function() {
        updateCharCount(this, document.getElementById('description-count'));
    });

    goalsTextarea.addEventListener('input', function() {
        updateCharCount(this, document.getElementById('goals-count'));
    });

    // Reset form functionality
    resetBtn.addEventListener('click', function() {
        if (confirm('Apakah Anda yakin ingin mereset form ke nilai semula?')) {
            studentSelect.value = originalValues.student_id;
            titleInput.value = originalValues.title;
            descriptionTextarea.value = originalValues.description;
            goalsTextarea.value = originalValues.short_term_goals;
            
            // Hide preview and show current
            studentPreview.classList.add('hidden');
            currentStudentDiv.classList.remove('opacity-50');
            
            // Update character counts
            updateCharCount(descriptionTextarea, document.getElementById('description-count'));
            updateCharCount(goalsTextarea, document.getElementById('goals-count'));
            
            // Remove error styling
            const inputs = document.querySelectorAll('input, textarea, select');
            inputs.forEach(input => input.classList.remove('border-red-500'));
        }
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        const requiredFields = ['student_id', 'title', 'description', 'short_term_goals'];
        let isValid = true;
        let firstInvalidField = null;

        requiredFields.forEach(fieldName => {
            const field = document.querySelector(`[name="${fieldName}"]`);
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('border-red-500');
                if (!firstInvalidField) {
                    firstInvalidField = field;
                }
            } else {
                field.classList.remove('border-red-500');
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi.');
            if (firstInvalidField) {
                firstInvalidField.focus();
            }
        }
    });

    // Real-time validation to remove error styling
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('border-red-500');
            }
        });
    });

    // Initialize character counters
    updateCharCount(descriptionTextarea, document.getElementById('description-count'));
    updateCharCount(goalsTextarea, document.getElementById('goals-count'));
});
</script>
@endsection