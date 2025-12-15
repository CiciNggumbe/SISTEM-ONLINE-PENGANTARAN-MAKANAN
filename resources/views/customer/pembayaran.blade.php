<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4 bg-light">

<div class="container">

    <div class="d-flex justify-content-between mb-4">
        <h4>💳 Pembayaran Saya</h4>
        <a href="{{ route('customer.DashboardCustomer') }}" class="btn btn-secondary">
            ⬅ Dashboard
        </a>
    </div>

    @forelse($detailOrders as $detail)
        @include('customer.components.payment_card', [
            'detail' => $detail,
            'showPayButton' => true
        ])
    @empty
        <div class="alert alert-info text-center">
            Belum ada pembayaran.
        </div>
    @endforelse

</div>

</body>
</html>
