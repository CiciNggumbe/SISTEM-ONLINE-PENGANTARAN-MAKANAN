<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .status-card {
            max-width: 600px;
            margin: 80px auto;
            background: linear-gradient(145deg, #ffffff, #e6f7ff);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 50px 40px;
            text-align: center;
            transition: transform 0.3s;
        }
        .status-card:hover {
            transform: translateY(-5px);
        }
        .status-card h4 {
            font-weight: 700;
            margin-bottom: 25px;
            color: #0d6efd;
        }
        .status-card p {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: #555;
        }
        .spinner-border {
            width: 3.5rem;
            height: 3.5rem;
            margin-top: 20px;
            color: #0d6efd;
            animation: spin 1.5s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg);}
            100% { transform: rotate(360deg);}
        }
        .btn-status {
            width: 80%;
            max-width: 250px;
            margin-bottom: 15px;
            font-weight: 600;
            border-radius: 50px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-status:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="status-card">
        <h4><i class="fas fa-burger"></i> Pesanan Anda Sedang Diproses</h4>
        <p>Seller sedang menyiapkan makanan Anda...</p>
        <p>Sedang mencari driver untuk pengiriman...</p>
        <div class="d-flex justify-content-center mt-4">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        <div class="d-flex flex-column align-items-center mt-4">
            <a href="{{ route('customer.listOrder') }}" class="btn btn-secondary btn-status"><i class="fas fa-arrow-left"></i> Kembali ke Pesanan Saya</a>
            <a href="{{ route('customer.DashboardCustomer') }}" class="btn btn-primary btn-status"><i class="fas fa-home"></i> Kembali ke Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>
