@extends('layouts.app')

@section('title', 'Edit Aktivitas')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 shadow rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Aktivitas</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                Terakhir diperbarui: {{ $activity->updated_at->format('d M Y, H:i') }}
            </p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100">
                ID: {{ $activity->id }}
            </span>
            @if($activity->status)
                @php
                    $statusClasses = [
                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400',
                        'in_progress' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400',
                        'completed' => 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400',
                        'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400'
                    ];
                    $statusLabels = [
                        'pending' => 'Tertunda',
                        'in_progress' => 'Berlangsung',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan'
                    ];
                @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$activity->status] ?? 'bg-gray-100 text-gray-800' }}">
                    {{ $statusLabels[$activity->status] ?? ucfirst($activity->status) }}
                </span>
            @endif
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

    {{-- Form Edit Activity --}}
    <form action="{{ route('activities.update', $activity) }}" method="POST">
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
                                {{ (old('student_id', $activity->student_id) == $student->id) ? 'selected' : '' }}>
                                {{ $student->name }} ({{ $student->access_code }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Siswa yang melakukan aktivitas ini</p>
                    @error('student_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Goal (Optional) --}}
                <div>
                    <label for="goal_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Pilih Goal (Opsional)
                    </label>
                    <select name="goal_id" id="goal_id"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Tidak terkait dengan Goal --</option>
                        @foreach($goals as $goal)
                            <option value="{{ $goal->id }}" 
                                {{ (old('goal_id', $activity->goal_id) == $goal->id) ? 'selected' : '' }}>
                                {{ Str::limit($goal->title, 50) }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kaitkan aktivitas dengan goal tertentu (jika ada)</p>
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
                        value="{{ old('date', $activity->date->format('Y-m-d')) }}"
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
                        <option value="pending" {{ (old('status', $activity->status) == 'pending') ? 'selected' : '' }}>
                            Tertunda
                        </option>
                        <option value="in_progress" {{ (old('status', $activity->status) == 'in_progress') ? 'selected' : '' }}>
                            Sedang Berlangsung
                        </option>
                        <option value="completed" {{ (old('status', $activity->status) == 'completed') ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="cancelled" {{ (old('status', $activity->status) == 'cancelled') ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                    </select>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Status pelaksanaan aktivitas saat ini</p>
                    @error('status')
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
                        <p><strong>Nama:</strong> {{ $activity->student->name }}</p>
                        <p><strong>Kode Akses:</strong> {{ $activity->student->access_code }}</p>
                        @if(isset($activity->student->age))
                            <p><strong>Usia:</strong> {{ $activity->student->age }} tahun</p>
                        @endif
                        @if(isset($activity->student->parent_name))
                            <p><strong>Orang Tua:</strong> {{ $activity->student->parent_name }}</p>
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

                {{-- Current Goal Info --}}
                @if($activity->goal)
                <div id="current-goal" class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4">
                    <h4 class="font-medium text-purple-900 dark:text-purple-300 mb-2">Goal Saat Ini:</h4>
                    <div class="text-sm text-purple-800 dark:text-purple-400">
                        <p><strong>Judul:</strong> {{ Str::limit($activity->goal->title, 50) }}</p>
                        <p><strong>Siswa:</strong> {{ $activity->goal->student->name }}</p>
                        <p><strong>Dibuat:</strong> {{ $activity->goal->created_at->format('d M Y') }}</p>
                    </div>
                </div>
                @endif

                {{-- Preview Goal Terpilih (untuk perubahan) --}}
                <div id="goal-preview" class="hidden bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-lg p-4">
                    <h4 class="font-medium text-indigo-900 dark:text-indigo-300 mb-2">Goal yang Akan Dipilih:</h4>
                    <div id="goal-info" class="text-sm text-indigo-800 dark:text-indigo-400">
                        <!-- Goal info will be populated by JavaScript -->
                    </div>
                </div>

                {{-- Status Helper --}}
                <div class="bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 dark:text-gray-300 mb-2">Panduan Status:</h4>
                    <div class="text-sm space-y-1">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 bg-yellow-500 rounded-full"></span>
                            <span class="text-gray-600 dark:text-gray-400">Tertunda: Aktivitas belum dimulai</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                            <span class="text-gray-600 dark:text-gray-400">Berlangsung: Sedang dikerjakan</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                            <span class="text-gray-600 dark:text-gray-400">Selesai: Sudah selesai dikerjakan</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                            <span class="text-gray-600 dark:text-gray-400">Dibatalkan: Aktivitas dibatalkan</span>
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
                    placeholder="Jelaskan detail aktivitas yang dilakukan, metode, hasil, dan observasi...">{{ old('description', $activity->description) }}</textarea>
                <div class="flex justify-between mt-1">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jelaskan secara detail tentang aktivitas yang dilakukan</p>
                    <span id="description-count" class="text-sm text-gray-500 dark:text-gray-400">0 karakter</span>
                </div>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Activity Date Info --}}
        <div class="mt-6 p-4 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-lg">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-indigo-700 dark:text-indigo-300">
                        <span class="font-medium">Informasi Tanggal:</span>
                    </p>
                    <div class="text-sm text-indigo-600 dark:text-indigo-400 mt-1 space-y-1">
                        <div>Tanggal asli: <strong>{{ $activity->date->format('d M Y (l)') }}</strong></div>
                        <div>{{ $activity->date->diffForHumans() }}</div>
                        <div>Status waktu: 
                            <strong>
                                @if($activity->date->isFuture())
                                    Akan datang
                                @elseif($activity->date->isToday())
                                    Hari ini
                                @else
                                    Sudah lewat
                                @endif
                            </strong>
                        </div>
                    </div>
                </div>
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
                        <li>• Goal bersifat opsional dan dapat diubah kapan saja</li>
                        <li>• Status dapat membantu tracking progress aktivitas</li>
                        <li>• Perubahan akan disimpan dengan timestamp saat ini</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row justify-between gap-4 mt-8">
            <div class="flex gap-3">
                <a href="{{ route('activities.index') }}"
                    class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition duration-200 text-center">
                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar
                </a>
                
                <a href="{{ route('activities.show', $activity) }}"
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
                    Update Aktivitas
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
    const currentStudentDiv = document.getElementById('current-student');
    const studentPreview = document.getElementById('student-preview');
    const studentInfo = document.getElementById('student-info');
    const currentGoalDiv = document.getElementById('current-goal');
    const goalPreview = document.getElementById('goal-preview');
    const goalInfo = document.getElementById('goal-info');
    const descriptionTextarea = document.getElementById('description');
    const resetBtn = document.getElementById('reset-form');
    
    // Store original values for reset functionality
    const originalValues = {
        student_id: '{{ $activity->student_id }}',
        goal_id: '{{ $activity->goal_id }}',
        date: '{{ $activity->date->format('Y-m-d') }}',
        status: '{{ $activity->status }}',
        description: `{{ addslashes($activity->description) }}`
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

    // Sample goal data (in real app, this would come from server)
    const goalsData = {
        @foreach($goals ?? [] as $goal)
        '{{ $goal->id }}': {
            title: '{{ addslashes($goal->title) }}',
            student_name: '{{ $goal->student->name }}',
            created_at: '{{ $goal->created_at->format('d M Y') }}'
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

        // Filter goals based on selected student
        filterGoalsByStudent(studentId);
    });

    // Show goal preview when selected (only if different from current)
    goalSelect.addEventListener('change', function() {
        const goalId = this.value;
        const currentGoalId = originalValues.goal_id;
        
        if (goalId && goalId !== currentGoalId && goalsData[goalId]) {
            const goal = goalsData[goalId];
            goalInfo.innerHTML = `
                <p><strong>Judul:</strong> ${goal.title}</p>
                <p><strong>Siswa:</strong> ${goal.student_name}</p>
                <p><strong>Dibuat:</strong> ${goal.created_at}</p>
            `;
            goalPreview.classList.remove('hidden');
            if (currentGoalDiv) {
                currentGoalDiv.classList.add('opacity-50');
            }
        } else {
            goalPreview.classList.add('hidden');
            if (currentGoalDiv) {
                currentGoalDiv.classList.remove('opacity-50');
            }
        }
    });

    // Filter goals based on selected student
    function filterGoalsByStudent(studentId) {
        const goalOptions = goalSelect.querySelectorAll('option');
        goalOptions.forEach(option => {
            if (option.value === '') return; // Skip empty option
            
            // In real app, you'd filter based on student_id from goals data
            // For now, we'll show all goals
            option.style.display = 'block';
        });
    }

    // Character counter for textarea
    function updateCharCount(textarea, countElement) {
        countElement.textContent = textarea.value.length + ' karakter';
    }

    descriptionTextarea.addEventListener('input', function() {
        updateCharCount(this, document.getElementById('description-count'));
    });

    // Reset form functionality
    resetBtn.addEventListener('click', function() {
        if (confirm('Apakah Anda yakin ingin mereset form ke nilai semula?')) {
            studentSelect.value = originalValues.student_id;
            goalSelect.value = originalValues.goal_id;
            document.getElementById('date').value = originalValues.date;
            document.getElementById('status').value = originalValues.status;
            descriptionTextarea.value = originalValues.description;
            
            // Hide previews and show current
            studentPreview.classList.add('hidden');
            goalPreview.classList.add('hidden');
            currentStudentDiv.classList.remove('opacity-50');
            if (currentGoalDiv) {
                currentGoalDiv.classList.remove('opacity-50');
            }
            
            // Update character count
            updateCharCount(descriptionTextarea, document.getElementById('description-count'));
            
            // Remove error styling
            const inputs = document.querySelectorAll('input, textarea, select');
            inputs.forEach(input => input.classList.remove('border-red-500'));
        }
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        const requiredFields = ['student_id', 'date', 'status', 'description'];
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

        input.addEventListener('change', function() {
            if (this.value.trim()) {
                this.classList.remove('border-red-500');
            }
        });
    });

    // Initialize character counter
    updateCharCount(descriptionTextarea, document.getElementById('description-count'));

    // Set today as max date for better UX (optional)
    const dateInput = document.getElementById('date');
    if (dateInput) {
        // Allow future dates for planning activities
        // dateInput.max = new Date().toISOString().split('T')[0];
    }
});
</script>
@endsection