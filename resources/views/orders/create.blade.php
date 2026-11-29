<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pesanan</title>
</head>
<body>

    <h1>Tambah Pesanan</h1>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <label>Nama Pelanggan</label><br>
        <select name="pelanggan_id" required>
            <option value="">-- Pilih Pelanggan --</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}">
                    {{ $customer->nama }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Nomor Pesanan</label><br>
        <input type="text" name="nomor_pesanan" required>
        <br><br>

        <label>Tanggal Pesanan</label><br>
        <input type="datetime-local" name="tanggal_pesanan" required>
        <br><br>

        <label>Total Harga</label><br>
        <input type="number" name="total_harga" min="0" required>
        <br><br>

        <label>Catatan</label><br>
        <textarea name="catatan"></textarea>
        <br><br>

        <label>Status Pesanan</label><br>
        <select name="status" required>
            <option value="menunggu">Menunggu</option>
            <option value="diproses">Diproses</option>
            <option value="selesai">Selesai</option>
            <option value="dibatalkan">Dibatalkan</option>
        </select>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="{{ route('orders.index') }}">Kembali</a>

</body>
</html>