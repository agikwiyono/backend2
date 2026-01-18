<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'age' => 'required|integer',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // 2. Proses Upload Gambar
        $imagePath = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('profiles', 'public');
            $imagePath = asset('storage/' . $path);
        }

        // 3. Simpan ke Database
        $user = User::create([
            'name' => $request->name,
            'address' => $request->address, // Pastikan menangkap input address
            'age' => $request->age,         // Pastikan menangkap input age
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profile_photo' => $imagePath,
        ]);

        return response()->json([
            'message' => 'Registrasi Berhasil',
            'user' => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email atau Password salah'], 401);
        }

        return response()->json([
            'message' => 'Login Berhasil',
            'user' => $user
        ], 200);
    }
}