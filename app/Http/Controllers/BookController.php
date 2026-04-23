<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Kos;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * 📅 Society melakukan booking kos
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kos_id' => 'required|exists:kos,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $user = Auth::user();

        // 🔒 Hanya society yang boleh booking
        if ($user->role !== 'society') {
            return response()->json([
                'message' => 'Tidak memiliki izin untuk melakukan booking kos!'
            ], 403);
        }

        $kos = Kos::findOrFail($data['kos_id']);

        $booking = Book::create([
            'kos_id' => $kos->id,
            'user_id' => $user->id,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Booking berhasil dibuat.',
            'data' => $booking
        ], 201);
    }

    /**
     * ✅ Owner mengubah status booking (accept / reject)
     */
    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,accept,reject'
        ]);

        $user = Auth::user();

        // 🔒 Hanya owner yang boleh ubah status
        if ($user->role !== 'owner') {
            return response()->json([
                'message' => 'Hanya owner yang dapat mengubah status booking!'
            ], 403);
        }

        $booking = Book::findOrFail($id);
        $kos = Kos::findOrFail($booking->kos_id);

        // 🔒 Pastikan owner ini pemilik kos yang dibooking
        if ($kos->user_id !== $user->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk mengubah status booking ini!'
            ], 403);
        }

        // Update status
        $booking->update([
            'status' => $data['status']
        ]);

        return response()->json([
            'message' => 'Status booking berhasil diubah.',
            'data' => $booking
        ]);
    }

    /**
     * 📖 Owner melihat riwayat booking dari semua kos miliknya
     */
    public function getOwnerBookings()
    {
        $user = Auth::user();

        // 🔒 Hanya owner yang bisa mengakses
        if ($user->role !== 'owner') {
            return response()->json([
                'message' => 'Tidak memiliki izin untuk melihat riwayat booking!'
            ], 403);
        }

        // Ambil semua kos milik owner
        $ownerKosIds = Kos::where('user_id', $user->id)->pluck('id');

        // Ambil semua booking berdasarkan kos yang dimiliki owner
        $bookings = Book::with(['user:id,name,email', 'kos:id,name,address'])
            ->whereIn('kos_id', $ownerKosIds)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Riwayat booking kos milik Anda berhasil diambil.',
            'total' => $bookings->count(),
            'data' => $bookings
        ]);
    }
    public function cetakNota($id)
    {
        $user = Auth::user();

        // // 🔒 Hanya society yang boleh mencetak nota
        if ($user->role !== 'society') {
            return response()->json([
                'message' => 'Hanya pengguna yang sudah login yang dapat mencetak nota!'
            ], 403);
        }

        $booking = Book::with('kos')->findOrFail($id);

         if (!$booking) {
        return response()->json([
            'message' => 'Booking tidak ditemukan!'
        ], 404);
        }

        // 🔒 Pastikan booking ini milik user yang sedang login
        if ($booking->user_id !== $user->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk mencetak nota milik orang lain!'
            ], 403);
        }

        // 🔒 Hanya boleh cetak jika status = accept
        if ($booking->status !== 'accept') {
            return response()->json([
                'message' => 'Nota hanya dapat dicetak setelah booking diterima oleh owner.'
            ], 403);
        }

        // Format data untuk ditampilkan di view
        $data = [
            'title' => 'Nota Booking Kos',
            'invoice' => 'INV-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT),
            'user' => $user,
            'kos' => $booking->kos,
            'booking' => $booking,
        ];

        // Buat tampilan PDF dari view
        $pdf = Pdf::loadView('nota', $data);

        // Preview langsung di browser (tanpa download otomatis)
        return $pdf->stream('nota-booking-' . $booking->id . '.pdf');
    }
}
