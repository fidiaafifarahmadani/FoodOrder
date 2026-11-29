<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu</title>
</head>
<body>

    <h1>Tambah Menu Makanan</h1>

    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Kategori</label><br>
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Nama Menu</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi"></textarea>
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" min="0" required>
        <br><br>

        <label>Gambar Menu</label><br>
        <input type="file" name="gambar" accept="image/*">
        <br><br>

        <label>Status</label><br>
        <input type="hidden" name="tersedia" value="0">
        <input type="checkbox" name="tersedia" value="1" checked>
        Tersedia
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="{{ route('menus.index') }}">Kembali</a>

</body>
</html>