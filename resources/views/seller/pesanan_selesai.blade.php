<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan | Seller</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #fff1e6, #ffffff);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        .page-title {
            font-weight: 700;
            color: #ff6f00;
            margin-bottom: 35px;
        }

        .order-card {
            border: none;
            border-radius: 22px;
            padding: 25px 28px;
            box-shadow: 0 18px 35px rgba(255,111,0,0.18);
            margin-bottom: 22px;
            animation: fadeInUp 0.6s ease;
            background: #fff;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .badge-status {
            background: rgba(255,111,0,0.15);
            color: #ff6f00;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 13px;
        }

        .order-info p {
            margin-bottom: 6px;
            font-size: 14.5px;
        }

        .btn-block {
            width: 100%;
            border-radius: 16px;
            font-weight: 600;
            padding: 12px;
            margin-top: 8px;
        }

        .btn-orange {
            background: linear-gradient(135deg, #ff6f00, #ff9800);
            color: #fff;
            border: none;
            box-shadow: 0 8px 18px rgba(255,111,0,0.45);
        }

        .btn-orange:hover {
            opacity: 0.9;
            color: #fff;
        }

        .btn-outline-orange {
            border: 2px solid #ff6f00;
            color: #ff6f00;
            background: transparent;
        }

        .btn-outline-orange:hover {
            background: #ff6f00;
            color: #fff;
        }

        .empty-state {
            background: #fff;
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 18px 35px rgba(255,111,0,0.15);
            text-align: center;
            max-width: 500px;
            margin: auto;
        }
    </style>
</head>

<body>
<div class="container py-5">

    <h3 class="page-title text-center">📦 Status Pesanan</h3>

    @if(session('success'))
        <div class="alert alert-success text-center fw-semibold">
            {{ session('success') }}
        </div>
    @endif

    @forelse($pesanan as $item)
        <div class="order-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    🍽 {{ $item->menu->nama_menu ?? '-' }}
                    <span class="text-muted fw-normal">Rp.{{ $item->total_orderan ?? 1 }}</span>
                </h5>
                <span class="badge-status">
                    {{ ucfirst($item->order->status_order) }}
                </span>
            </div>

            <div class="order-info mb-3">
                <p><strong>Customer:</strong> {{ $item->order->customer->nama_customer ?? '-' }}</p>
                <p><strong>Status Pesanan:</strong>
                    <span class="text-warning fw-semibold">
                        {{ ucfirst($item->order->status_order) }}
                    </span>
                </p>
            </div>

            <form action="{{ route('seller.pesanan.selesai', $item->id_detailorder) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-orange btn-block">
                    ✅ Tandai Pesanan Selesai
                </button>
            </form>

            <a href="{{ route('seller.dashboard') }}" class="btn btn-outline-orange btn-block">
                🏠 Kembali ke Dashboard
            </a>
        </div>
    @empty
        <div class="empty-state">
            <h5 class="fw-bold text-warning mb-2">
                Tidak ada pesanan yang sedang diproses
            </h5>
            <p class="text-muted mb-4">
                Semua pesanan telah selesai 🎉
            </p>

            <a href="{{ route('seller.dashboard') }}" class="btn btn-orange btn-block">
                🏠 Kembali ke Dashboard
            </a>
        </div>
    @endforelse

</div>
</body>
</html>
