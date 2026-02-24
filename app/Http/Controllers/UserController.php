<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller{

    public function index(Request $request) {

        $user = User::where('role', 'user')->get();
        return view('admin.users.index', compact('user'));
    }

    public function create(){
        return view('admin.users.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50',
            'nis' => 'required|string|max:20|unique:users,nis',
            'password' => 'required|min:4|confirmed',

        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'nis' => $request->nis,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect()->route('admin.users.create')
        ->with('success', 'Akun siswa berhasil dibuat');
    }

    public function edit($id){
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id){
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,'. $user->id,
            'nis' => 'required|unique:users,nis,' . $user->id,
        ]);

        if ($request->filled('password')){
            $request->validate([
                'password' => 'min:4|confirmed'
            ]);

            $user->password = Hash::make($request->password);
            $user->save();
        }

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'nis' => $request->nis,

        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun siswa berhasil diperbarui');
    }

    public function destroy($id){
        User::findOrFail($id)->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun siswa berhasil dihapus');
    }
}
