<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .payment-card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .payment-card:hover {
            transform: translateY(-3px);
        }
        .btn-pay {
            background-color: #28a745;
            color: white;
            font-weight: 600;
        }
        .btn-pay:hover {
            background-color: #218838;
        }
    </style>
</head>
<body class="p-4">

<div class="container">

    <h3 class="mb-4 text-center">💳 Pembayaran</h3>

    {{-- CARD DETAIL PESANAN --}}
    @include('customer.components.payment_card', [
        'detail' => $detailOrder,
        'showPayButton' => false
    ])

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="row mt-4 g-3">

        {{-- TRANSFER --}}
        <div class="col-md-6">
            <div class="card payment-card p-3 h-100">
                <h5>🏦 Transfer Bank</h5>
                @if($detailOrder->order->seller)
                    <p class="mb-1"><strong>Bank:</strong> {{ $detailOrder->order->seller->nama_bank }}</p>
                    <p class="mb-1"><strong>No Rekening:</strong> {{ $detailOrder->order->seller->no_rekening }}</p>
                    <p class="mb-1"><strong>Atas Nama:</strong> {{ $detailOrder->order->seller->atas_nama }}</p>
                @else
                    <p class="text-danger mb-0">⚠ Seller belum mengatur rekening pembayaran.</p>
                @endif
            </div>
        </div>

        {{-- QRIS --}}
        <div class="col-md-6">
            <div class="card payment-card p-3 text-center h-100">
                <h5>📱 QRIS</h5>
                @if($detailOrder->order->seller && $detailOrder->order->seller->qris_image)
                    <img src="{{ asset('qris/'.$detailOrder->order->seller->qris_image) }}" class="img-fluid my-3" style="max-width: 200px">
                    <p class="text-muted">Scan QRIS untuk menyelesaikan pembayaran</p>
                @else
                    <p class="text-danger">⚠ QRIS belum disediakan oleh seller.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- TOMBOL BAYAR --}}
   <form action="{{ route('customer.payment.processSingle', $detailOrder->id_detailorder) }}" method="POST" class="text-center mt-4">
    @csrf
    <input type="hidden" name="metode_pemb" value="{{ $metode }}">
    <button type="submit" class="btn btn-pay btn-lg">💸 Bayar Sekarang</button>
</form>


    {{-- KEMBALI --}}
    <div class="text-center mt-3">
        <a href="{{ route('customer.listOrder') }}" class="btn btn-secondary">⬅ Kembali ke Pesanan Saya</a>
    </div>

</div>

</body>
</html>
