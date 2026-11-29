<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembayaran</title>
</head>
<body>

    <h1>Data Pembayaran</h1>

    <a href="{{ route('payments.create') }}">+ Tambah Pembayaran</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Pesanan</th>
                <th>Metode Pembayaran</th>
                <th>Jumlah Bayar</th>
                <th>Tanggal Pembayaran</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->order->nomor_pesanan ?? '-' }}</td>
                    <td>{{ $payment->metode_pembayaran }}</td>
                    <td>Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>{{ $payment->tanggal_pembayaran }}</td>
                    <td>{{ $payment->status }}</td>
                    <td>
                        <a href="{{ route('payments.edit', $payment->id) }}">Edit</a>

                        <form action="{{ route('payments.destroy', $payment->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus pembayaran ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data pembayaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>