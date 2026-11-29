<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
</head>
<body>

    <h1>Tambah Pelanggan</h1>

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf

        <label>Nama Pelanggan</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email">
        <br><br>

        <label>Nomor HP</label><br>
        <input type="text" name="no_hp">
        <br><br>

        <label>Alamat</label><br>
        <textarea name="alamat"></textarea>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="{{ route('customers.index') }}">Kembali</a>

</body>
</html>