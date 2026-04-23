<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; }
        .container { padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td, th { border: 1px solid #999; padding: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>{{ $title }}</h2>
            <p><strong>{{ $invoice }}</strong></p>
        </div>

        <p><strong>Nama:</strong> {{ $user->name }}</p>
        <p><strong>Kos:</strong> {{ $kos->name }}</p>
        <p><strong>Alamat:</strong> {{ $kos->address }}</p>
        <p><strong>Tanggal Mulai:</strong> {{ $booking->start_date }}</p>
        <p><strong>Tanggal Selesai:</strong> {{ $booking->end_date }}</p>
        <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
        <p><strong>Dibuat pada:</strong> {{ $booking->created_at->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>
