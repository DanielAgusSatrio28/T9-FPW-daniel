<!DOCTYPE html>
<html>
<head>
    <title>Tambah Product</title>
</head>
<body>
    <h1>Tambah Product</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <label>Nama Produk:</label>
        <input type="text" name="product_name" required><br>

        <label>Unit:</label>
        <input type="text" name="unit" required><br>

        <label>Type:</label>
        <input type="text" name="type" required><br>

        <label>Information:</label>
        <textarea name="information"></textarea><br>

        <label>Qty:</label>
        <input type="number" name="qty" required><br>

        <label>Producer:</label>
        <input type="text" name="producer" required><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
