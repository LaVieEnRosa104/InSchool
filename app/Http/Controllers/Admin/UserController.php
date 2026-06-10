<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
    public function index()
    {
        $users = User::where('role', 'guru')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nuptk' => 'required|string|size:16|unique:users,nuptk',
            'nama' => 'required|string|max:255',
            'wali_kelas' => 'nullable|string|in:X,XI,XII',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $validated['role'] = 'guru';
        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'Data Guru berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        if ($user->role !== 'guru') {
            abort(403, 'Akses hanya untuk data Guru.');
        }
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->role !== 'guru') {
            abort(403, 'Akses hanya untuk data Guru.');
        }

        $validated = $request->validate([
            'nuptk' => ['required', 'string', 'size:16', Rule::unique('users')->ignore($user->id)],
            'nama' => 'required|string|max:255',
            'wali_kelas' => 'nullable|string|in:X,XI,XII',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Data Guru berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'guru') {
            abort(403, 'Akses hanya untuk data Guru.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Data Guru berhasil dihapus!');
    }
}