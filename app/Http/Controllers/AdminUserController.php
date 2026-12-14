<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = Admin::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:admins,username',
            'email' => 'nullable|email|max:255|unique:admins,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);

        Admin::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna administrator baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = Admin::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = Admin::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:admins,username,' . $user->id,
            'email' => 'nullable|email|max:255|unique:admins,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data administrator berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = Admin::findOrFail($id);

        if (Auth::guard('admin')->id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun administrator yang sedang digunakan saat ini.');
        }

        if (Admin::count() <= 1) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Sistem harus memiliki minimal satu akun administrator aktif.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun administrator berhasil dihapus!');
    }
}
