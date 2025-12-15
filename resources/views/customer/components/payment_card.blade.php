<div class="card mb-3 shadow-sm">
    <div class="row g-0">

        {{-- GAMBAR MENU --}}
        <div class="col-md-4">
            <img
                src="{{ asset('images/menu/' . ($detail->menu->gambar_menu ?? 'default.jpg')) }}"
                class="img-fluid rounded-start"
                style="height: 160px; object-fit: cover;"
                alt="{{ $detail->menu->nama_menu }}">
        </div>

        {{-- KONTEN --}}
        <div class="col-md-8">
            <div class="card-body">

                <h5 class="mb-1">{{ $detail->menu->nama_menu }}</h5>
                <small class="text-muted">
                    Seller: {{ $detail->order->seller->nama_seller ?? '-' }}
                </small>

                <hr>

                <p class="fw-bold">
                    Total Bayar:
                    Rp {{ number_format($detail->total_orderan,0,',','.') }}
                </p>

                {{-- STATUS --}}
                @if($detail->payments->count() > 0)
                    <span class="badge bg-success">Sudah Dibayar</span>
                @else
                    <span class="badge bg-warning text-dark">Belum Dibayar</span>
                @endif

                {{-- TOMBOL BAYAR --}}
                @if($detail->payments->count() == 0 && ($showPayButton ?? false))
                    <form action="{{ route('customer.payment.processSingle', $detail->id_detailorder) }}"
                          method="POST" class="mt-3">
                        @csrf

                        <select name="metode_pemb" class="form-select mb-2" required>
                            <option value="">-- Pilih Metode Pembayaran --</option>
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>

                        <button class="btn btn-primary w-100">
                            💳 Bayar Sekarang
                        </button>
                    </form>
                @endif

            </div>
        </div>
    </div>
</div>
