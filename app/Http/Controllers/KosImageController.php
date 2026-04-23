<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KosImage;
use App\Models\Kos;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KosImageController extends Controller
{
    /**
     * Tampilkan semua gambar berdasarkan kos
     * (bisa diakses semua user, termasuk society)
     */
    public function index($kos_id)
    {
        $images = KosImage::where('kos_id', $kos_id)->get();

        return response()->json([
            'data' => $images
        ]);
    }

    /**
     * Tambah gambar ke kos (hanya owner pemilik kos)
     */
    public function store(Request $request, $kos_id)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $kos = Kos::findOrFail($kos_id);

        // Cek kepemilikan kos
        if ($kos->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Tidak memiliki izin untuk menambahkan!'
            ], 403);
        }

        // Simpan file ke storage/public/kos_images
        $path = $request->file('file')->store('kos_images', 'public');

        // Simpan ke database
        $image = KosImage::create([
            'kos_id' => $kos->id,
            'file' => $path,
        ]);

        return response()->json([
            'message' => 'Gambar kos berhasil ditambahkan.',
            'data' => $image
        ], 201);
    }

    /**
     * Hapus gambar (hanya owner pemilik kos)
     */
    public function destroy($kos_id, $id)
{
    $image = KosImage::findOrFail($id);
    $kos = Kos::findOrFail($kos_id);

    // Pastikan gambar memang milik kos ini
    if ($image->kos_id != $kos->id) {
        return response()->json([
            'message' => 'Gambar ini tidak termasuk dalam kos yang dimaksud.'
        ], 400);
    }

    // Pastikan owner-nya sama
    if ($kos->user_id !== Auth::id()) {
        return response()->json([
            'message' => 'Tidak memiliki izin untuk menghapus!'
        ], 403);
    }

    // Hapus file fisik
    if (Storage::disk('public')->exists($image->file)) {
        Storage::disk('public')->delete($image->file);
    }

    // Hapus dari database
    $image->delete();

    return response()->json([
        'message' => 'Gambar kos berhasil dihapus.'
    ]);
}

}
