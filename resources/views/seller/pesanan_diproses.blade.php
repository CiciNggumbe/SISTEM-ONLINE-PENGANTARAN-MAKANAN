<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Diproses | Seller</title>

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
            margin-bottom: 30px;
        }

        .status-card {
            max-width: 520px;
            width: 100%;
            border-radius: 24px;
            border: none;
            padding: 32px;
            box-shadow: 0 22px 40px rgba(255,111,0,0.18);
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

        .icon-success {
            font-size: 4.5rem;
        }

        .badge-status {
            background: rgba(255, 111, 0, 0.15);
            color: #ff6f00;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 18px;
        }

        .info-text {
            font-size: 15px;
            margin-bottom: 6px;
        }

        .progress {
            height: 18px;
            border-radius: 50px;
            overflow: hidden;
            background-color: #ffe0c2;
        }

        .progress-bar {
            font-weight: 600;
            letter-spacing: 0.4px;
            background: linear-gradient(135deg, #ff6f00, #ff9800);
        }

        .btn-block {
            width: 100%;
            border-radius: 16px;
            font-weight: 600;
            padding: 12px;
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
            padding: 35px 30px;
            border-radius: 24px;
            box-shadow: 0 18px 35px rgba(255,111,0,0.15);
            text-align: center;
            max-width: 480px;
        }
    </style>
</head>

<body class="d-flex flex-column align-items-center justify-content-center py-5">

<h3 class="page-title">🚚 Pesanan Sedang Diproses</h3>

@forelse($pesanan as $detailOrder)
<div class="card status-card text-center mb-4">

    <div class="icon-success text-warning mb-3">✅</div>

    <span class="badge-status">Pesanan Disetujui</span>

    <p class="info-text">
        <strong>Menu:</strong>
        {{ $detailOrder->menu->nama_menu ?? 'Menu Tidak Diketahui' }}
        x {{ $detailOrder->total_orderan ?? 1 }}
    </p>

    <p class="info-text">
        <strong>Customer:</strong>
        {{ $detailOrder->order->customer->nama_customer ?? '-' }}
    </p>

    <p class="fw-semibold text-warning mb-3">
        Driver sedang mengantar pesanan 🚴‍♂️
    </p>

    <div class="progress mb-4">
        <div class="progress-bar progress-bar-striped progress-bar-animated"
             role="progressbar"
             style="width: 50%;">
            50% • Dalam Perjalanan
        </div>
    </div>

    <a href="{{ route('seller.pesanan.baru') }}" class="btn btn-orange btn-block mb-2">
        ⬅ Kembali ke Pesanan Baru
    </a>

    <a href="{{ route('seller.dashboard') }}" class="btn btn-outline-orange btn-block mb-2">
        🏠 Kembali ke Dashboard
    </a>

    <form action="{{ route('seller.pesanan.selesai', $detailOrder->id_detailorder) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-orange btn-block">
            ✅ Tandai Pesanan Selesai
        </button>
    </form>

</div>
@empty
<div class="empty-state">
    <h5 class="fw-bold text-warning mb-2">Tidak ada pesanan yang sedang diproses</h5>
    <p class="text-muted mb-4">Semua pesanan sudah selesai 🎉</p>

    <a href="{{ route('seller.dashboard') }}" class="btn btn-orange btn-block">
        🏠 Kembali ke Dashboard
    </a>
</div>
@endforelse

</body>
</html>
