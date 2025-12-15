<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Unggah Bukti Transfer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .upload-card {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .btn-upload {
            background-color: #28a745;
            color: white;
            font-weight: 600;
        }
        .btn-upload:hover {
            background-color: #218838;
        }
        .preview-img {
            max-width: 100%;
            margin-top: 15px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="upload-card text-center">
        <h4 class="mb-3">💾 Unggah Bukti Transfer</h4>
        <p>Silakan unggah bukti transfer untuk menyelesaikan pembayaran:</p>

        <form action="{{ route('customer.payment.processUpload', $detailOrder->id_detailorder) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <input type="file" class="form-control" id="bukti_transfer" name="bukti_transfer" accept="image/*" required>
            </div>

            <img id="preview" class="preview-img d-none">

            <button type="submit" class="btn btn-upload btn-lg mt-3">💸 Upload Bukti</button>
        </form>

        <a href="{{ route('customer.listOrder') }}" class="btn btn-secondary mt-3">⬅ Kembali ke Pesanan Saya</a>
    </div>

</div>

<script>
    const fileInput = document.getElementById('bukti_transfer');
    const preview = document.getElementById('preview');

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(e){
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        }
    });
</script>

</body>
</html>
