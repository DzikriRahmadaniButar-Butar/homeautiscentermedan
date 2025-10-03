@extends('layouts.app')

@section('title', 'Tambah Aktivitas Baru')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 shadow rounded-xl p-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Tambah Aktivitas Baru</h2>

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

    {{-- Form Create Activity --}}
    <form action="{{ route('activities.store') }}" method="POST">
        @csrf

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
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }} ({{ $student->access_code }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Pilih siswa yang melakukan aktivitas</p>
                    @error('student_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Goal --}}
                <div>
                    <label for="goal_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Pilih Goal <span class="text-red-500">*</span>
                    </label>
                    <select name="goal_id" id="goal_id"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Goal --</option>
                        @foreach($goals as $goal)
                            <option value="{{ $goal->id }}" 
                                data-student-id="{{ $goal->student_id }}"
                                {{ old('goal_id') == $goal->id ? 'selected' : '' }}>
                                {{ $goal->title }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Pilih goal yang terkait dengan aktivitas ini</p>
                    @error('goal_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal Aktivitas --}}
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tanggal Aktivitas <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date" id="date"
                        value="{{ old('date', date('Y-m-d')) }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Pilih tanggal pelaksanaan aktivitas</p>
                    @error('date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Aktivitas --}}
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Status Aktivitas <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Status --</option>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Tertunda</option>
                        <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>Sedang Berlangsung</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Tentukan status pelaksanaan aktivitas</p>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Right Column --}}
            <div class="space-y-4">
                {{-- Preview Siswa Terpilih --}}
                <div id="student-preview" class="hidden bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <h4 class="font-medium text-blue-900 dark:text-blue-300 mb-2">Informasi Siswa:</h4>
                    <div id="student-info" class="text-sm text-blue-800 dark:text-blue-400">
                        <!-- Student info will be populated by JavaScript -->
                    </div>
                </div>

                {{-- Preview Goal Terpilih --}}
                <div id="goal-preview" class="hidden bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                    <h4 class="font-medium text-green-900 dark:text-green-300 mb-2">Informasi Goal:</h4>
                    <div id="goal-info" class="text-sm text-green-800 dark:text-green-400">
                        <!-- Goal info will be populated by JavaScript -->
                    </div>
                </div>

                {{-- Status Info --}}
                <div class="bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 dark:text-gray-300 mb-2">Keterangan Status:</h4>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <div class="flex items-center">
                            <span class="w-3 h-3 bg-yellow-400 rounded-full mr-2"></span>
                            <span><strong>Tertunda:</strong> Aktivitas yang akan dilakukan</span>
                        </div>
                        <div class="flex items-center">
                            <span class="w-3 h-3 bg-blue-400 rounded-full mr-2"></span>
                            <span><strong>Sedang Berlangsung:</strong> Aktivitas yang sedang berjalan</span>
                        </div>
                        <div class="flex items-center">
                            <span class="w-3 h-3 bg-green-400 rounded-full mr-2"></span>
                            <span><strong>Selesai:</strong> Aktivitas yang sudah selesai</span>
                        </div>
                        <div class="flex items-center">
                            <span class="w-3 h-3 bg-red-400 rounded-full mr-2"></span>
                            <span><strong>Dibatalkan:</strong> Aktivitas yang dibatalkan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Full Width Fields --}}
        <div class="mt-6 space-y-4">
            {{-- Deskripsi Aktivitas --}}
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Deskripsi Aktivitas <span class="text-red-500">*</span>
                </label>
                <textarea name="description" id="description" rows="6"
                    class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Jelaskan secara detail aktivitas yang dilakukan, metode yang digunakan, hasil yang dicapai, dan catatan penting lainnya...">{{ old('description') }}</textarea>
                <div class="flex justify-between mt-1">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jelaskan secara detail tentang aktivitas yang dilakukan</p>
                    <span id="description-count" class="text-sm text-gray-500 dark:text-gray-400">0 karakter</span>
                </div>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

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
                        <li>• Pastikan memilih siswa dan goal yang sesuai</li>
                        <li>• Deskripsi yang detail akan membantu dalam monitoring perkembangan</li>
                        <li>• Pilih status yang tepat sesuai kondisi aktivitas saat ini</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row justify-between gap-4 mt-8">
            <a href="{{ route('activities.index') }}"
                class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition duration-200 text-center">
                <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar
            </a>
            
            <div class="flex gap-3">
                <button type="button" id="save-draft" 
                    class="px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition duration-200">
                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    Simpan Draft
                </button>
                
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-200">
                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Aktivitas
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
    const goalSelect = document.getElementById('goal_id');
    const studentPreview = document.getElementById('student-preview');
    const goalPreview = document.getElementById('goal-preview');
    const studentInfo = document.getElementById('student-info');
    const goalInfo = document.getElementById('goal-info');
    const descriptionTextarea = document.getElementById('description');
    
    // Sample student data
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

    // Sample goal data
    const goalsData = {
        @foreach($goals ?? [] as $goal)
        '{{ $goal->id }}': {
            title: '{{ $goal->title }}',
            student_id: '{{ $goal->student_id }}',
            description: '{{ Str::limit($goal->description ?? '', 100) }}'
        },
        @endforeach
    };

    // Show student preview when selected
    studentSelect.addEventListener('change', function() {
        const studentId = this.value;
        if (studentId && studentsData[studentId]) {
            const student = studentsData[studentId];
            studentInfo.innerHTML = `
                <p><strong>Nama:</strong> ${student.name}</p>
                <p><strong>Usia:</strong> ${student.age} tahun</p>
                <p><strong>Orang Tua:</strong> ${student.parent_name}</p>
                <p><strong>Kode Akses:</strong> ${student.access_code}</p>
            `;
            studentPreview.classList.remove('hidden');
            
            // Filter goals based on selected student
            filterGoalsByStudent(studentId);
        } else {
            studentPreview.classList.add('hidden');
            resetGoalFilter();
        }
    });

    // Show goal preview when selected
    goalSelect.addEventListener('change', function() {
        const goalId = this.value;
        if (goalId && goalsData[goalId]) {
            const goal = goalsData[goalId];
            goalInfo.innerHTML = `
                <p><strong>Judul:</strong> ${goal.title}</p>
                <p><strong>Deskripsi:</strong> ${goal.description}</p>
            `;
            goalPreview.classList.remove('hidden');
        } else {
            goalPreview.classList.add('hidden');
        }
    });

    // Filter goals based on selected student
    function filterGoalsByStudent(studentId) {
        const options = goalSelect.querySelectorAll('option');
        options.forEach(option => {
            if (option.value === '') return;
            
            const optionStudentId = option.getAttribute('data-student-id');
            if (optionStudentId === studentId) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
                if (option.selected) {
                    goalSelect.value = '';
                    goalPreview.classList.add('hidden');
                }
            }
        });
    }

    // Reset goal filter
    function resetGoalFilter() {
        const options = goalSelect.querySelectorAll('option');
        options.forEach(option => {
            option.style.display = '';
        });
        goalSelect.value = '';
        goalPreview.classList.add('hidden');
    }

    // Character counter
    function updateCharCount(textarea, countElement) {
        countElement.textContent = textarea.value.length + ' karakter';
    }

    descriptionTextarea.addEventListener('input', function() {
        updateCharCount(this, document.getElementById('description-count'));
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        const requiredFields = ['student_id', 'goal_id', 'date', 'status', 'description'];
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

    // Real-time validation
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('border-red-500');
            }
        });
    });

    // Save draft functionality
    document.getElementById('save-draft').addEventListener('click', function() {
        alert('Fitur simpan draft akan segera tersedia!');
    });

    // Initialize character counter
    updateCharCount(descriptionTextarea, document.getElementById('description-count'));

    // Trigger change event if student is pre-selected
    if (studentSelect.value) {
        studentSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection