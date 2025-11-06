<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_telp' => 'required|string|unique:users,nomor_telp',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'required|string|max:600',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'nama' => $data['nama'],
            'nomor_telp' => $data['nomor_telp'],
            'tempat_lahir' => $data['tempat_lahir'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'alamat' => $data['alamat'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        return redirect()->intended('/dashboard');
    }
}
