<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /**
     * ✏️ Update profil owner (nama & nomor telepon saja)
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = auth()->user(); // Ambil user dari JWT token

            // 🔒 Pastikan hanya owner yang bisa mengubah profil
            if (!$user || $user->role !== 'owner') {
                return response()->json([
                    'message' => 'Hanya owner yang dapat mengubah profil ini!'
                ], 403);
            }

            // ✅ Validasi input
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'phone' => 'required|string|max:20',
            ]);

            // 🧩 Update data owner
            $user->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
            ]);

            return response()->json([
                'message' => 'Profil owner berhasil diperbarui ✅',
                'data' => $user
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan pada server.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
