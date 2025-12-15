<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Saya | FoodMate</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fff1e6, #ffffff);
            min-height: 100vh;
        }

        .page-title {
            font-weight: 700;
            color: #ff6f00;
        }

        .btn-orange {
            background: linear-gradient(135deg,#ff6f00,#ff9800);
            color: #fff;
            border-radius: 14px;
            font-weight: 600;
            border: none;
            box-shadow: 0 6px 14px rgba(255,111,0,0.45);
        }

        .btn-orange:hover {
            opacity: .9;
            color: #fff;
        }

        .order-card {
            background: #fff;
            border-radius: 22px;
            border: none;
            box-shadow: 0 18px 35px rgba(255,111,0,0.18);
            overflow: hidden;
            margin-bottom: 24px;
            animation: fadeInUp .6s ease;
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

        .menu-img {
            height: 170px;
            width: 100%;
            object-fit: cover;
        }

        .badge-status {
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 50px;
            font-weight: 600;
        }

        .badge-paid {
            background: rgba(40,167,69,.15);
            color: #28a745;
        }

        .badge-pending {
            background: rgba(255,193,7,.2);
            color: #856404;
        }

        .action-btn {
            border-radius: 14px;
            font-weight: 600;
            padding: 8px 14px;
        }

        .empty-state {
            background: #fff;
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 18px 35px rgba(255,111,0,0.15);
            text-align: center;
            max-width: 480px;
            margin: auto;
        }
    </style>
</head>

<body class="py-4">

<div class="container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h4 class="page-title mb-0">🛒 Pesanan Saya</h4>

        <a href="{{ route('customer.DashboardCustomer') }}" class="btn btn-orange">
            ⬅ Kembali ke Dashboard
        </a>
    </div>

    {{-- LIST PESANAN --}}
    @forelse($orders as $order)
        <div class="order-card">
            <div class="row g-0 align-items-center">

                {{-- GAMBAR --}}
                <div class="col-md-4">
                    <img src="{{ asset('images/menu/' . ($order->menu->gambar_menu ?? 'default.jpg')) }}"
                         class="menu-img"
                         alt="{{ $order->menu->nama_menu }}">
                </div>

                {{-- DETAIL --}}
                <div class="col-md-8">
                    <div class="p-4">

                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">
                                🍽 {{ $order->menu->nama_menu }}
                            </h5>

                            @if($order->status_order === 'paid')
                                <span class="badge-status badge-paid">Sudah Dibayar</span>
                            @else
                                <span class="badge-status badge-pending">Belum Dibayar</span>
                            @endif
                        </div>

                        <p class="mb-1">Jumlah: {{ $order->jumlah }}</p>

                        <p class="fw-bold mb-3">
                            Total: Rp {{ number_format($order->total_keseluruhan,0,',','.') }}
                        </p>

                        {{-- AKSI --}}
                        <div class="d-flex gap-2 flex-wrap">

                            @if($order->status_order === 'pending')
                                <a href="{{ route('customer.payment_single', $order->id_order) }}"
                                   class="btn btn-orange action-btn btn-sm">
                                    💳 Bayar
                                </a>
                            @endif

                            <a href="{{ route('customer.detailOrder', $order->id_order) }}"
                               class="btn btn-outline-primary action-btn btn-sm">
                                📄 Detail
                            </a>

                            <form action="{{ route('customer.deleteOrder', $order->id_order) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger action-btn btn-sm">
                                    🗑 Hapus
                                </button>
                            </form>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <h5 class="fw-bold text-warning mb-2">
                Belum ada pesanan
            </h5>
            <p class="text-muted mb-4">
                Yuk pesan makanan favoritmu sekarang 🍜
            </p>

            <a href="{{ route('customer.DashboardCustomer') }}" class="btn btn-orange">
                🏠 Kembali ke Dashboard
            </a>
        </div>
    @endforelse

</div>

</body>
</html>
