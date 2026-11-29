<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembayaran</title>
</head>
<body>

    <h1>Tambah Pembayaran</h1>

    <form action="{{ route('payments.store') }}" method="POST">
        @csrf

        <label>Nomor Pesanan</label><br>
        <select name="pesanan_id" required>
            <option value="">-- Pilih Pesanan --</option>
            @foreach($orders as $order)
                <option value="{{ $order->id }}">
                    {{ $order->nomor_pesanan }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Metode Pembayaran</label><br>
        <select name="metode_pembayaran" required>
            <option value="">-- Pilih Metode --</option>
            <option value="tunai">Tunai</option>
            <option value="transfer">Transfer</option>
            <option value="e-wallet">E-Wallet</option>
        </select>
        <br><br>

        <label>Jumlah Bayar</label><br>
        <input type="number" name="jumlah_bayar" min="0" required>
        <br><br>

        <label>Tanggal Pembayaran</label><br>
        <input type="datetime-local" name="tanggal_pembayaran">
        <br><br>

        <label>Status Pembayaran</label><br>
        <select name="status" required>
            <option value="menunggu">Menunggu</option>
            <option value="berhasil">Berhasil</option>
            <option value="gagal">Gagal</option>
        </select>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="{{ route('payments.index') }}">Kembali</a>

</body>
</html>