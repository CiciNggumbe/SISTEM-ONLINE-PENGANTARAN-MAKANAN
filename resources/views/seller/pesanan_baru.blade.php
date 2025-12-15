<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Baru | Seller</title>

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

        .btn-orange {
            background: linear-gradient(135deg, #ff6f00, #ff9800);
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 14px;
            box-shadow: 0 8px 18px rgba(255,111,0,0.45);
        }

        .btn-orange:hover {
            opacity: 0.9;
            color: #fff;
        }

        .order-card {
            border: none;
            border-radius: 22px;
            overflow: hidden;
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

        .menu-img {
            height: 170px;
            width: 100%;
            object-fit: cover;
        }

        .no-img {
            height: 170px;
            background: #ffe0cc;
            color: #ff6f00;
            font-weight: 600;
        }

        .badge-status {
            background: rgba(255,111,0,0.15);
            color: #ff6f00;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 13px;
        }

        .action-btn {
            border-radius: 14px;
            font-weight: 600;
            padding: 10px 14px;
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

<body class="py-4">

<div class="container">

    <!-- Kembali ke Dashboard -->
    <div class="mb-4">
        <a href="{{ route('seller.dashboard') }}" class="btn btn-orange">
            ⬅ Kembali ke Dashboard
        </a>
    </div>

    <h3 class="page-title">📦 Pesanan Baru</h3>

    @if(session('success'))
        <div class="alert alert-success fw-semibold text-center">
            {{ session('success') }}
        </div>
    @endif

    @forelse($orders as $detail)
        @php
            $payment = $detail->payments->sortByDesc('created_at')->first();
            $jumlah = $detail->total_orderan ?? 1;
        @endphp

        <div class="order-card">
            <div class="row g-0">

                <!-- Gambar Menu -->
                <div class="col-md-3">
                    @if($detail->menu && $detail->menu->gambar_menu)
                        <img src="{{ asset('images/menu/'.$detail->menu->gambar_menu) }}"
                             class="menu-img">
                    @else
                        <div class="no-img d-flex align-items-center justify-content-center">
                            No Image
                        </div>
                    @endif
                </div>

                <!-- Detail Pesanan -->
                <div class="col-md-9">
                    <div class="p-4">

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">
                                🍽 {{ $detail->menu->nama_menu ?? 'Menu Tidak Diketahui' }}
                                <span class="text-muted fw-normal">x {{ $jumlah }}</span>
                            </h5>

                            <span class="badge-status">
                                Pesanan Baru
                            </span>
                        </div>

                        <p class="mb-1">
                            <strong>Customer:</strong>
                            {{ $detail->order->customer->nama_customer ?? '-' }}
                        </p>

                        <p class="mb-3">
                            <strong>Total Harga:</strong>
                            Rp {{ number_format($jumlah, 0, ',', '.') }}
                        </p>

                        <!-- Bukti Transfer -->
                        @if($payment && $payment->bukti_transfer)
                            <p class="fw-semibold mb-1">Bukti Transfer:</p>
                            <img src="{{ asset('bukti_transfer/' . urlencode($payment->bukti_transfer)) }}"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-width: 260px;">
                        @else
                            <p class="text-danger fw-semibold">
                                ⚠ Customer belum mengunggah bukti transfer
                            </p>
                        @endif

                        <!-- Aksi -->
                        <div class="mt-3">
                            @if($payment && $payment->status == 'menunggu')
                                <form action="{{ route('seller.pesanan.konfirmasi', $detail->id_detailorder) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success action-btn me-2">
                                        ✅ Setujui
                                    </button>
                                </form>

                                <form action="{{ route('customer.deleteOrder', $detail->order->id_order) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger action-btn">
                                        🗑 Hapus
                                    </button>
                                </form>
                            @elseif($payment && $payment->status == 'disetujui')
                                <span class="badge bg-secondary mt-2">
                                    Pesanan sudah disetujui
                                </span>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <h5 class="fw-bold text-warning mb-2">
                Tidak ada pesanan baru
            </h5>
            <p class="text-muted mb-4">
                Semua pesanan sudah diproses 🚀
            </p>

            <a href="{{ route('seller.dashboard') }}" class="btn btn-orange">
                🏠 Kembali ke Dashboard
            </a>
        </div>
    @endforelse

</div>

</body>
</html>
