<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan | Seller</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #fffaf5; font-family: 'Poppins', sans-serif; margin: 0; }
        .sidebar { position: fixed; top: 0; left: 0; width: 230px; height: 100vh; background-color: #ff8c42; color: #fff; display: flex; flex-direction: column; padding: 30px 0; }
        .sidebar a { color: white; padding: 12px 25px; text-decoration: none; display: flex; gap: 10px; border-radius: 20px; margin: 5px 15px; transition: .3s; }
        .sidebar a.active, .sidebar a:hover { background-color: #ffb385; }
        .topbar { margin-left: 230px; background-color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 6px rgba(0,0,0,.1); }
        .content { margin-left: 230px; padding: 30px; }
        .card { border-radius: 20px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .progress { height: 20px; border-radius: 10px; }
        .progress-bar { font-weight: bold; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4 class="text-center">🍜 Seller Panel</h4>
        <a href="{{ route('seller.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('sellerMenu') }}">🍔 Daftar Menu</a>
        <a href="{{ route('seller.pesanan.baru') }}">⏱ Pesanan Baru</a>
        <a href="{{ route('seller.status.pesanan') }}" class="active">🚚 Status Pesanan</a>
        <a href="{{ route('seller.pesanan.selesai') }}">✔ Pesanan Selesai</a>
        <a href="{{ route('seller.profile') }}">👤 Profil</a>
        <a href="#" onclick="document.getElementById('logout-form').submit();">🚪 Logout</a>
        <form id="logout-form" action="{{ route('logoutSeller') }}" method="POST" style="display:none;">@csrf</form>
    </div>

    <div class="topbar">
        <h5>Selamat Datang, {{ $seller->nama_seller }} 👋</h5>
        <div class="user">
            <img src="{{ $seller->foto_seller ? asset('sellers/'.$seller->foto_seller) : asset('default/default-profile.png') }}" width="40" height="40" style="border-radius:50%">
            <span>Seller Aktif</span>
        </div>
    </div>

    <div class="content">
       
          <!-- Tombol Kembali ke Dashboard -->
    <div class="mb-4">
        <a href="{{ route('seller.dashboard') }}" class="btn btn-primary">
            🏠 Kembali ke Dashboard
        </a>
    </div>

        @forelse($pesanan as $item)
        <div class="card p-3">
            <h5>Menu: {{ $item->menu->nama_menu ?? '-' }} x {{ $item->total_orderan ?? 1 }}</h5>
            <p>Customer: {{ $item->order->customer->nama_customer ?? '-' }}</p>
            <p>Status Pembayaran: {{ $item->order->status_pembayaran ?? '-' }}</p>
            <p>Status Order: {{ $item->status_order }}</p>

@if($item->status_order == 'diproses')
    <div class="progress mb-3">
        <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" style="width:50%">
            50% - Diproses
        </div>
    </div>
@elseif($item->status_order == 'selesai')
    <div class="progress mb-3">
        <div class="progress-bar bg-success" style="width:100%">
            ✅ Selesai
        </div>
    </div>
@endif


            <form action="{{ route('seller.pesanan.selesai', $item->id_detailorder) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success w-100">✅ Tandai Pesanan Selesai</button>
            </form>
        </div>
        @empty
            <p class="text-muted">Belum ada pesanan yang sedang diproses.</p>
        @endforelse
    </div>

</body>
</html>
