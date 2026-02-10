<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Shop Pakaian</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }

        /* HEADER */
        .header {
            background: #ff6b81;
            padding: 16px 24px;
            color: white;
            font-size: 20px;
            font-weight: 700;
        }

        /* CONTAINER */
        .container {
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 16px;
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,.08);
            transition: .25s;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,.12);
        }

        .card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .card-body {
            padding: 14px;
        }

        .title {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 6px;
        }

        .model {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 10px;
        }

        .stock {
            font-size: 14px;
            margin-bottom: 12px;
        }

        .btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 10px;
            background: #ff6b81;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn:hover {
            background: #ee4d2d;
        }
    </style>
</head>
<body>

<div class="header">
    🛍️  PRINCE AND PRINCCES SHOP
</div>

<div class="container">
    <div class="grid">
        @foreach ($pakaians as $pakaian)
            <div class="card">
                <img src="{{ asset('storage/' . $pakaian->gambar) }}" alt="{{ $pakaian->nama_pakaian }}">

                <div class="card-body">
                    <div class="title">{{ $pakaian->nama_pakaian }}</div>
                    <div class="model">{{ $pakaian->model_pakaian }}</div>
                    <div class="stock">Stok: {{ $pakaian->jumlah_pakaian }}</div>

                    <a href="{{ route('shop.sewa', $pakaian->id) }}" class="btn">
                        Sewa Sekarang
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
