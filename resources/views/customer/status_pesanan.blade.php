<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan | FoodMate</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fffaf5; margin: 0; }
        .sidebar { position: fixed; top: 0; left: 0; width: 230px; height: 100vh; background-color: #ff8c42; color: #fff; display: flex; flex-direction: column; padding: 30px 0; }
        .sidebar a { color: white; padding: 12px 25px; text-decoration: none; display: flex; gap: 10px; border-radius: 20px; margin: 5px 15px; transition: .3s; }
        .sidebar a.active, .sidebar a:hover { background-color: #ffb385; }
        .topbar { margin-left: 230px; background-color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 6px rgba(0,0,0,.1); }
        .content { margin-left: 230px; padding: 30px; }
        .card { border-radius: 20px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
    <h4 class="text-center">FoodMate</h4>
    <a href="{{ route('customer.DashboardCustomer') }}" class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">🏠 Beranda</a>
    <a href="{{ route('customer.listOrder') }}">📦 Pesanan</a>
    <a href="{{ route('customer.statusPesanan') }}" class="{{ request()->routeIs('customer.statusPesanan') ? 'active' : '' }}">🛵 Status Pesanan</a>
    <a href="{{ route('customer.profile') }}" class="{{ request()->routeIs('customer.profile') ? 'active' : '' }}">⚙ Profil</a>
    <a href="{{ url('/logout') }}">🚪 Keluar</a>
</div>

    <!-- TOPBAR -->
    <div class="topbar">
        <h5>Selamat Datang, {{ session('customer.nama_customer') }}!</h5>
        <div class="user d-flex align-items-center gap-2">
            <img src="{{ asset('images/jisoo.jpg') }}" width="40" height="40" style="border-radius:50%">
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <h4>🛵 Status Pesanan</h4>
        <div class="row">
            @forelse($orders as $order)
                @foreach($order->detailOrders as $detail)
                    @php
                        $payment = $detail->payments->sortByDesc('created_at')->first();
                    @endphp
                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm p-3">
                            <p><strong>Menu:</strong> {{ $detail->menu->nama_menu ?? 'Menu Tidak Diketahui' }} x {{ $detail->total_orderan ?? 1 }}</p>
                            <p><strong>Status Pembayaran:</strong> 
                                @if($payment)
                                    @if($payment->status == 'menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($payment->status == 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">Belum Upload</span>
                                @endif
                            </p>
                            <p><strong>Status Order:</strong> 
                                @if($order->status_order == 'diproses')
                                    <span class="badge bg-info text-dark">Dalam Perjalanan</span>
                                @elseif($order->status_order == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">Menunggu</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            @empty
                <p class="text-muted">Belum ada pesanan.</p>
            @endforelse
        </div>
    </div>

</body>
</html>
