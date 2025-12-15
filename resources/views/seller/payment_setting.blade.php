<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Setting | Seller</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .payment-card {
            max-width: 620px;
            margin: auto;
            background: #fff;
            border-radius: 24px;
            border: none;
            padding: 35px;
            box-shadow: 0 20px 40px rgba(255,111,0,0.2);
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

        label {
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 14px;
            padding: 12px 14px;
            border: 1px solid #ffd6b3;
        }

        .form-control:focus {
            border-color: #ff6f00;
            box-shadow: 0 0 0 .15rem rgba(255,111,0,.25);
        }

        .btn-orange {
            background: linear-gradient(135deg,#ff6f00,#ff9800);
            color: #fff;
            border-radius: 14px;
            font-weight: 600;
            border: none;
            padding: 12px 20px;
            box-shadow: 0 6px 15px rgba(255,111,0,.45);
        }

        .btn-orange:hover {
            opacity: .95;
            color: #fff;
        }

        .btn-back {
            border-radius: 14px;
            font-weight: 600;
        }

        .qris-preview {
            width: 160px;
            border-radius: 18px;
            border: 4px solid #ffe0c7;
            box-shadow: 0 10px 25px rgba(255,111,0,0.25);
        }
    </style>
</head>

<body class="py-5">

<div class="container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h3 class="page-title mb-0">💳 Pengaturan Pembayaran</h3>

        <a href="{{ route('seller.dashboard') }}" class="btn btn-secondary btn-back">
            ⬅ Kembali ke Dashboard
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- CARD --}}
    <div class="payment-card">

        <form action="{{ route('seller.save.payment.setting') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Nama Bank</label>
                <input type="text" name="nama_bank" class="form-control"
                       placeholder="Contoh: BCA / BRI / Mandiri"
                       value="{{ $seller->nama_bank ?? '' }}">
            </div>

            <div class="mb-3">
                <label>No Rekening</label>
                <input type="text" name="no_rekening" class="form-control"
                       placeholder="Masukkan nomor rekening"
                       value="{{ $seller->no_rekening ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Atas Nama</label>
                <input type="text" name="atas_nama" class="form-control"
                       placeholder="Nama pemilik rekening"
                       value="{{ $seller->atas_nama ?? '' }}">
            </div>

            <div class="mb-4">
                <label>QRIS</label>
                <input type="file" name="qris_image" class="form-control">

                @if(!empty($seller->qris_image))
                    <div class="text-center mt-3">
                        <img src="{{ asset('qris/' . $seller->qris_image) }}"
                             alt="QRIS"
                             class="qris-preview">
                    </div>
                @endif
            </div>

            <div class="text-center">
                <button class="btn btn-orange px-5">
                    💾 Simpan Pengaturan
                </button>
            </div>

        </form>
    </div>

</div>

</body>
</html>
