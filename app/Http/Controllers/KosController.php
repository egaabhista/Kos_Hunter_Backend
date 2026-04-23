<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KosController extends Controller
{
    // Semua user bisa melihat daftar kos (termasuk society)
    public function index(Request $request)
    {
        $gender = $request->query('gender');
        $query = Kos::with(['images', 'facilities']);

        if ($gender) {
            $query->where('gender', $gender);
        }

        return response()->json($query->get());
    }

    // Detail kos
    public function show($id)
    {
        $kos = Kos::with(['images', 'facilities', 'reviews'])->findOrFail($id);
        return response()->json($kos);
    }

    // Menampilkan kos berdasarkan gender
    public function getByGender($gender)
    {
        $allowed = ['male', 'female', 'all'];

        if (!in_array($gender, $allowed)) {
            return response()->json([
                'message' => 'Gender tidak valid. Gunakan: male, female, atau all.'
            ], 400);
        }

        $kos = Kos::with(['images', 'facilities'])
            ->where('gender', $gender)
            ->get();

        return response()->json($kos);
    }

    // Hanya owner yang bisa menambah kos
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'owner') {
            return response()->json(['message' => 'Login Sebagai Owner Untuk Menambahkan Kos!'], 403);
        }

        $data = $request->validate([
            'name' => 'required|string',
            'address' => 'nullable|string',
            'price_per_month' => 'required|integer',
            'gender' => 'required|in:male,female,all',
        ]);

        // Otomatis isi user_id berdasarkan siapa yang login
        $data['user_id'] = $user->id;

        $kos = Kos::create($data);

        return response()->json([
            'message' => 'Data kos berhasil ditambahkan',
            'data' => $kos
        ], 201);
    }

    // Hanya owner pemilik kos yang bisa update
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $kos = Kos::findOrFail($id);

        // Cegah owner lain update kos yang bukan miliknya
        if ($kos->user_id !== $user->id) {
            return response()->json([
                'message' => 'Tidak memiliki izin untuk mengubah!'
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'address' => 'nullable|string',
            'price_per_month' => 'sometimes|required|integer',
            'gender' => 'sometimes|required|in:male,female,all'
        ]);

        $kos->update($validated);

        return response()->json([
            'message' => 'Data kos berhasil diperbarui',
            'data' => $kos
        ]);
    }

    // Hanya owner pemilik kos yang bisa hapus
    public function destroy($id)
    {
        $user = Auth::user();
        $kos = Kos::findOrFail($id);

        if ($kos->user_id !== $user->id) {
            return response()->json([
                'message' => 'Tidak memiliki izin untuk menghapus!'
            ], 403);
        }

        $kos->delete();

        return response()->json([
            'message' => 'Data kos berhasil dihapus'
        ]);
    }
}                                             