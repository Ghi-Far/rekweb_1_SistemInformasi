
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk via API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h3>Edit Produk (PUT ke API)</h3>

    <form action="{{ route('client.products.update', $product['id']) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text"
                   name="name"
                   value="{{ $product['name'] }}"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ $product['description'] ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number"
                   name="price"
                   value="{{ $product['price'] }}"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number"
                   name="stock"
                   value="{{ $product['stock'] }}"
                   class="form-control"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">Update ke API</button>

        <a href="{{ route('client.products.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>

</body>
</html>
