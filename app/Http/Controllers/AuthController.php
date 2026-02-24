<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm(){
        $title = 'login';
        return view('auth.login', compact('title'));
    }

    public function login(Request $request){
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $admin = User::where('username', $request->login)
        ->where('role','admin')
        ->first();

        if($admin && Hash::check($request->password, $admin->password)){
            Auth::login($admin);
            $request->session()->regenerate();

            return redirect()->route('aspirasi.index');
        }

        $user = User::where('username', $request->login)
        ->where('role', 'user')
        ->first();

        if ($user && Hash::check($request->password, $user->password)){
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('aspirasi.index');
        }

        return back()->withErros([
            'login' => 'Username atau password salah'
        ]);
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil');
    }
}
