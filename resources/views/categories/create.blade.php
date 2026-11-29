<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
</head>
<body>

    <h1>Tambah Kategori</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label>Nama Kategori</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi"></textarea>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="{{ route('categories.index') }}">Kembali</a>

</body>
</html>