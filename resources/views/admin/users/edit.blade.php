@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 shadow rounded-xl p-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Edit User</h2>

    {{-- Form Edit User --}}
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nama --}}
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama</label>
            <input type="text" name="name" id="name"
                value="{{ old('name', $user->name) }}"
                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
            <input type="email" name="email" id="email"
                value="{{ old('email', $user->email) }}"
                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Role --}}
        <div class="mb-4">
            <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Role</label>
            <select name="role" id="role"
                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="therapist" {{ old('role', $user->role) === 'therapist' ? 'selected' : '' }}>Terapis</option>
            </select>
            @error('role')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Checkbox Ganti Password --}}
        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" id="change_password" name="change_password" value="1" 
                    {{ old('change_password') ? 'checked' : '' }}
                    class="rounded border-gray-300">
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Ganti Password</span>
            </label>
        </div>

        {{-- Input Password --}}
        <div id="password_fields" class="mb-4 {{ old('change_password') ? '' : 'hidden' }}">
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password Baru</label>
                <input type="password" name="password" id="password"
                    class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-between mt-6">
            <a href="{{ route('admin.users.index') }}"
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg">
                Batal
            </a>
            <div class="flex gap-2">
                <button type="button" onclick="confirmDelete({{ $user->id }})"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    Hapus
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                    Simpan
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 max-w-md mx-auto shadow-lg">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Konfirmasi Hapus</h3>
        <p class="text-gray-600 dark:text-gray-300 mb-6">Apakah Anda yakin ingin menghapus user ini? Aksi ini tidak dapat dibatalkan.</p>
        <div class="flex justify-end gap-3">
            <button type="button" onclick="closeDeleteModal()"
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded-lg">
                Batal
            </button>
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Script --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('change_password');
    const passwordFields = document.getElementById('password_fields');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('password_confirmation');

    checkbox.addEventListener('change', function() {
        if (this.checked) {
            passwordFields.classList.remove('hidden');
            passwordInput.required = true;
        } else {
            passwordFields.classList.add('hidden');
            passwordInput.required = false;
            passwordInput.value = '';
            confirmPasswordInput.value = '';
        }
    });
});

function confirmDelete(userId) {
    const form = document.getElementById('deleteForm');
    form.action = `/admin/users/${userId}`;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
}
</script>
@endsection