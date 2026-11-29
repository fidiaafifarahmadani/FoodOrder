<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu</title>
</head>
<body>

    <h1>Edit Menu Makanan</h1>

    <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Kategori</label><br>
        <select name="kategori_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ $menu->kategori_id == $category->id ? 'selected' : '' }}>
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Nama Menu</label><br>
        <input type="text" name="nama" value="{{ $menu->nama }}" required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi">{{ $menu->deskripsi }}</textarea>
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" min="0" value="{{ $menu->harga }}" required>
        <br><br>

        <label>Gambar Menu</label><br>
        @if($menu->gambar)
            <img src="{{ asset('storage/' . $menu->gambar) }}" width="100">
            <br>
        @endif
        <input type="file" name="gambar" accept="image/*">
        <br><br>

        <label>Status</label><br>
        <input type="hidden" name="tersedia" value="0">
        <input type="checkbox" name="tersedia" value="1"
            {{ $menu->tersedia ? 'checked' : '' }}>
        Tersedia
        <br><br>

        <button type="submit">Perbarui</button>
    </form>

    <br>
    <a href="{{ route('menus.index') }}">Kembali</a>

</body>
</html>