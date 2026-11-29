<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Menu</title>
</head>
<body>
    <h1>Data Menu</h1>

    <a href="{{ route('menus.create') }}">+ Tambah Menu</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Gambar</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $menu)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $menu->nama }}</td>
                    <td>{{ $menu->category->nama ?? '-' }}</td>
                    <td>
                 @if($menu->gambar)
        <img src="{{ asset('storage/' . $menu->gambar) }}" width="100">
    @else
        Tidak ada gambar
    @endif
                    </td> 
                    <td>{{ $menu->category->nama ?? '-' }}</td>
                    <td>Rp{{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td>{{ $menu->tersedia ? 'Tersedia' : 'Tidak tersedia' }}</td>
                    <td>
                        <a href="{{ route('menus.edit', $menu->id) }}">Edit</a>

                        <form action="{{ route('menus.destroy', $menu->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus menu ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>