<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Simpan review utama dari society
    public function store(Request $request)
    {
        $data = $request->validate([
            'kos_id' => 'required|exists:kos,id',
            'comment' => 'required|string',
            'rating' => 'required|integer|min:1|max:10'
        ]);

        $data['user_id'] = Auth::id();
        $review = Review::create($data);

        return response()->json([
            'message' => 'Review berhasil ditambahkan.',
            'data' => $review
        ], 201);
    }

    // Owner membalas review
    public function reply(Request $request, $review_id)
    {
        $request->validate([
            'comment' => 'required|string'
        ]);

        $parentReview = Review::findOrFail($review_id);
        $kos = Kos::findOrFail($parentReview->kos_id);

        // Cek apakah user yang login adalah owner dari kos tersebut
        if ($kos->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk membalas review ini.'
            ], 403);
        }

        // Buat balasan baru
        $reply = Review::create([
            'kos_id' => $kos->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
            'rating' => null, // reply tidak butuh rating
            'parent_id' => $parentReview->id
        ]);

        return response()->json([
            'message' => 'Balasan berhasil ditambahkan.',
            'data' => $reply
        ], 201);
    }

    // Tampilkan semua review beserta balasannya
    public function index($kos_id)
    {
        $reviews = Review::with(['replies', 'replies.user'])
            ->where('kos_id', $kos_id)
            ->whereNull('parent_id')
            ->get();

        return response()->json([
            'data' => $reviews
        ]);
    }
}
