<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pembayaran</title>
</head>
<body>

    <h1>Edit Pembayaran</h1>

    <form action="{{ route('payments.update', $payment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nomor Pesanan</label><br>
        <select name="pesanan_id" required>
            @foreach($orders as $order)
                <option value="{{ $order->id }}"
                    {{ $payment->pesanan_id == $order->id ? 'selected' : '' }}>
                    {{ $order->nomor_pesanan }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Metode Pembayaran</label><br>
        <select name="metode_pembayaran" required>
            <option value="tunai" {{ $payment->metode_pembayaran == 'tunai' ? 'selected' : '' }}>Tunai</option>
            <option value="transfer" {{ $payment->metode_pembayaran == 'transfer' ? 'selected' : '' }}>Transfer</option>
            <option value="e-wallet" {{ $payment->metode_pembayaran == 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
        </select>
        <br><br>

        <label>Jumlah Bayar</label><br>
        <input type="number" name="jumlah_bayar" min="0"
               value="{{ $payment->jumlah_bayar }}" required>
        <br><br>

        <label>Tanggal Pembayaran</label><br>
        <input type="datetime-local" name="tanggal_pembayaran"
               value="{{ $payment->tanggal_pembayaran ? $payment->tanggal_pembayaran->format('Y-m-d\TH:i') : '' }}">
        <br><br>

        <label>Status Pembayaran</label><br>
        <select name="status" required>
            <option value="menunggu" {{ $payment->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="berhasil" {{ $payment->status == 'berhasil' ? 'selected' : '' }}>Berhasil</option>
            <option value="gagal" {{ $payment->status == 'gagal' ? 'selected' : '' }}>Gagal</option>
        </select>
        <br><br>

        <button type="submit">Perbarui</button>
    </form>

    <br>
    <a href="{{ route('payments.index') }}">Kembali</a>

</body>
</html>