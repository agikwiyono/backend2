<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RentalController extends Controller
{
    /**
     * Menyimpan data penyewaan baru ke database
     * Fungsi ini dipanggil setelah Flutter berhasil melakukan verifikasi wajah 4 tahap.
     */
    public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'car_name' => 'required',
        'verification_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('verification_photo')) {
        // Simpan foto ke folder storage/app/public/verifications
        $path = $request->file('verification_photo')->store('verifications', 'public');
        
        $rental = Rental::create([
            'user_id' => $request->user_id,
            'car_name' => $request->car_name,
            'car_type' => $request->car_type,
            'price' => $request->price,
            'face_verified' => true,
            'verification_photo' => $path, // Simpan path foto
            'status' => 'active',
        ]);

        return response()->json(['message' => 'Sewa Berhasil & Foto Tersimpan', 'data' => $rental], 201);
    }
}

    /**
     * Mengambil daftar riwayat sewa milik user tertentu
     * Digunakan untuk memfungsikan menu "Sewa" di Flutter.
     */
    public function index($user_id)
    {
        try {
            $rentals = Rental::where('user_id', $user_id)
                             ->orderBy('created_at', 'desc')
                             ->get();

            return response()->json([
                'message' => 'Data riwayat sewa berhasil diambil',
                'data'    => $rentals
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}