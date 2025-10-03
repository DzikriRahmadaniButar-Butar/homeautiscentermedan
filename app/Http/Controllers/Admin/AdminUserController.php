<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    private function checkAdminAccess()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Access denied. Admin access required.');
        }
    }

    public function index(Request $request)
    {
        $this->checkAdminAccess();

        $query = User::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('created_at', 'desc')
                       ->paginate(10)
                       ->withQueryString();

        return view('admin.users.index', compact('users'));
    }


    public function create()
    {
        $this->checkAdminAccess();
        
        return view('admin.users.create');
    }
    
    public function store(Request $request)
    {
        $this->checkAdminAccess();
    
        // Validasi input
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', 'string', 'in:admin,therapist'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    
        try {
            $validated = $request->validate($rules);
    
            // Buat user baru
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'password' => Hash::make($validated['password']),
                'email_verified_at' => now(), // Auto verify email untuk admin created users
            ]);
    
            return redirect()
                ->route('admin.users.index')
                ->with('success', '✅ User baru berhasil ditambahkan.');
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->validator)
                ->withInput();
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menambah user: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit(User $user)
    {
        $this->checkAdminAccess();
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->checkAdminAccess();

        // Validasi dasar (tanpa password)
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'string', 'in:admin,therapist'],
        ];

        // Tambahkan validasi password hanya jika checkbox change_password dicentang
        if ($request->has('change_password')) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        $validated = $request->validate($rules);

        // Data yang akan diupdate
        $updateData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'role'  => $validated['role'],
        ];

        // Update password hanya jika checkbox dicentang dan password valid
        if ($request->has('change_password') && isset($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()
            ->route('admin.users.index', $user->id)
            ->with('success', '✅ User berhasil diperbarui.');
    }

    public function show(User $user)
    {
        $this->checkAdminAccess();
        
        return view('admin.users.show', compact('user'));
    }

    public function destroy(User $user)
    {
        $this->checkAdminAccess();

        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'Tidak dapat menghapus admin terakhir.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                        ->with('success', 'User berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        $this->checkAdminAccess();

        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        $userIds = $request->user_ids;

        if (in_array(auth()->id(), $userIds)) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $adminUsers = User::where('role', 'admin')->whereIn('id', $userIds)->count();
        $totalAdmins = User::where('role', 'admin')->count();

        if ($adminUsers >= $totalAdmins) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'Tidak dapat menghapus semua admin.');
        }

        User::whereIn('id', $userIds)->delete();

        return redirect()->route('admin.users.index')
                        ->with('success', count($userIds) . ' user berhasil dihapus.');
    }

    public function toggleStatus(User $user)
    {
        $this->checkAdminAccess();

        $user->update([
            'is_active' => !($user->is_active ?? true)
        ]);

        $status = $user->is_active ? 'Aktifkan' : 'Nonaktifkan';

        return redirect()->back()
                        ->with('success', "User berhasil {$status}.");
    }
}
