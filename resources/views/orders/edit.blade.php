<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pesanan</title>
</head>
<body>

    <h1>Edit Pesanan</h1>

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Pelanggan</label><br>
        <select name="pelanggan_id" required>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}"
                    {{ $order->pelanggan_id == $customer->id ? 'selected' : '' }}>
                    {{ $customer->nama }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Nomor Pesanan</label><br>
        <input type="text" name="nomor_pesanan"
               value="{{ $order->nomor_pesanan }}" required>
        <br><br>

        <label>Tanggal Pesanan</label><br>
        <input type="datetime-local" name="tanggal_pesanan"
               value="{{ $order->tanggal_pesanan ? $order->tanggal_pesanan->format('Y-m-d\TH:i') : '' }}"
               required>
        <br><br>

        <label>Total Harga</label><br>
        <input type="number" name="total_harga" min="0"
               value="{{ $order->total_harga }}" required>
        <br><br>

        <label>Catatan</label><br>
        <textarea name="catatan">{{ $order->catatan }}</textarea>
        <br><br>

        <label>Status Pesanan</label><br>
        <select name="status" required>
            <option value="menunggu" {{ $order->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
        <br><br>

        <button type="submit">Perbarui</button>
    </form>

    <br>
    <a href="{{ route('orders.index') }}">Kembali</a>

</body>
</html>