<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Detail Pesanan</title>
</head>
<body>
    <h1>Tambah Detail Pesanan</h1>

    <form action="{{ route('order-details.store') }}" method="POST">
        @csrf

        <label>Pesanan:</label><br>
        <select name="pesanan_id" required>
            <option value="">Pilih Pesanan</option>
            @foreach($orders as $order)
                <option value="{{ $order->id }}">
                    {{ $order->nomor_pesanan }}
                </option>
            @endforeach
        </select><br><br>

        <label>Menu:</label><br>
        <select name="id_menu" required>
            <option value="">Pilih Menu</option>
            @foreach($menus as $menu)
                <option value="{{ $menu->id }}">
                    {{ $menu->nama }}
                </option>
            @endforeach
        </select><br><br>

        <label>Jumlah:</label><br>
        <input type="number" name="jumlah" min="1" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="harga" min="0" required><br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('order-details.index') }}">Kembali</a>
    </form>
</body>
</html>