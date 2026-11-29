<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
</head>
<body>

    <h1>Edit Kategori</h1>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Kategori</label><br>
        <input type="text" name="nama"
               value="{{ $category->nama }}" required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi">{{ $category->deskripsi }}</textarea>
        <br><br>

        <button type="submit">Perbarui</button>
    </form>

    <br>
    <a href="{{ route('categories.index') }}">Kembali</a>

</body>
</html>