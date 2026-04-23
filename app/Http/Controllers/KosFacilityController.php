<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KosFacility;
use App\Models\Kos;
use Illuminate\Support\Facades\Auth;

class KosFacilityController extends Controller
{
    /**
     * Tampilkan semua fasilitas berdasarkan kos (boleh diakses semua user)
     */
    public function index($kos_id)
    {
        $facilities = KosFacility::where('kos_id', $kos_id)->get();

        return response()->json([
            'data' => $facilities
        ]);
    }

    /**
     * Tambah fasilitas ke kos (hanya owner dari kos tersebut)
     */
    public function store(Request $request, $kos_id)
    {
        $request->validate([
            'facility' => 'required|string|max:255'
        ]);

        $kos = Kos::findOrFail($kos_id);

        // Cek kepemilikan
        if ($kos->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Tidak memiliki izin untuk menambahkan!'
            ], 403);
        }

        $facility = KosFacility::create([
            'kos_id' => $kos->id,
            'facility' => $request->facility,
        ]);

        return response()->json([
            'message' => 'Fasilitas berhasil ditambahkan.',
            'data' => $facility
        ], 201);
    }

    /**
     * Update fasilitas (hanya owner pemilik kos)
     */
    public function update(Request $request, $kos_id, $id)
{
    $facility = KosFacility::findOrFail($id);
    $kos = Kos::findOrFail($kos_id);

    if ($kos->user_id !== auth()->id()) {
        return response()->json(['message' => 'Tidak memiliki izin untuk mengubah!'], 403);
    }

    if ($facility->kos_id != $kos->id) {
        return response()->json(['message' => 'Fasilitas tidak sesuai kos.'], 403);
    }

    $data = $request->validate([
        'facility' => 'required|string|max:255'
    ]);

    $facility->update($data);

    return response()->json([
        'message' => 'Fasilitas berhasil diperbarui.',
        'data' => $facility
    ]);
}

public function destroy($kos_id, $id)
{
    $facility = KosFacility::findOrFail($id);
    $kos = Kos::findOrFail($kos_id);

    if ($kos->user_id !== auth()->id()) {
        return response()->json(['message' => 'Tidak memiliki izin untuk menghapus!'], 403);
    }

    if ($facility->kos_id != $kos->id) {
        return response()->json(['message' => 'Fasilitas tidak sesuai kos.'], 403);
    }

    $facility->delete();

    return response()->json(['message' => 'Fasilitas berhasil dihapus.']);
}

}
