<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sewa Pakaian</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Inter, sans-serif;
            background: #f8fafc;
        }

        .header {
            background: #ff6b81;
            color: white;
            padding: 16px 24px;
            font-weight: 700;
            font-size: 18px;
        }

        .container {
            max-width: 1000px;
            margin: 24px auto;
            padding: 0 16px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,.08);
        }

        img {
            width: 100%;
            border-radius: 14px;
            object-fit: cover;
        }

        h2 {
            margin-top: 0;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 14px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
        }

        .btn {
            background: #ff6b81;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn:hover {
            background: #ee4d2d;
        }

        .info {
            color: #6b7280;
            margin-bottom: 10px;
        }

        @media(max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="header">
    🛍️ Form Penyewaan Pakaian
</div>

<div class="container">

    {{-- INFO PRODUK --}}
    <div class="card">
        <img src="{{ asset('storage/' . $pakaian->gambar) }}" alt="">
        <h2>{{ $pakaian->nama_pakaian }}</h2>
        <div class="info">Model: {{ $pakaian->model_pakaian }}</div>
        <div class="info">Stok tersedia: {{ $pakaian->jumlah_pakaian }}</div>
    </div>

    {{-- FORM SEWA --}}
    <div class="card">
        <h2>Data Penyewa</h2>

       <form method="POST" action="{{ route('shop.sewa.proses', $pakaian->id) }}">
    @csrf

    <div>
        <label>Nama Penyewa</label>
        <input type="text" name="nama_penyewa" required>
    </div>

    <div>
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" required>
    </div>

    <div>
        <label>Durasi Sewa (hari)</label>
        <input type="number" name="durasi_sewa" min="1" required>
    </div>

    <button type="submit">Ajukan Sewa</button>
</form>
        
    </div>

</div>

</body>
</html>
