<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth/login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required',

        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->with('loginError', 'Login Failed');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'username' => 'required|min:3|max:255|unique:users',
            'email' => 'required|email:dns|unique:users',
            'password' => 'required|min:5|max:255',
            'phone_number' => 'required|numeric|digits_between:10,15',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Enkripsi kata sandi sebelum menyimpan
        $validatedData = $validator->validated();
        $validatedData['password'] = Hash::make($validatedData['password']);

        // Tambahkan tipe pengguna sebagai 'client'
        $validatedData['type'] = 'client';

        // Simpan data ke database
        User::create($validatedData);

        // Redirect menggunakan nama rute
        return redirect('/auth')->with('success', 'Registration successful, please login.');
    }

    public function logout(Request $request) {
        Auth::logout();

        // persiapan untuk data login terbaru
        $request->session()->invalidate();
        $request->session()->regenerateToken();
     
        return redirect('/');
    }
}
