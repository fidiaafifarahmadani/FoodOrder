<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>
</head>
<body>

    <h1>Edit Pelanggan</h1>

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Pelanggan</label><br>
        <input type="text" name="nama"
               value="{{ $customer->nama }}" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email"
               value="{{ $customer->email }}">
        <br><br>

        <label>Nomor HP</label><br>
        <input type="text" name="no_hp"
               value="{{ $customer->no_hp }}">
        <br><br>

        <label>Alamat</label><br>
        <textarea name="alamat">{{ $customer->alamat }}</textarea>
        <br><br>

        <button type="submit">Perbarui</button>
    </form>

    <br>
    <a href="{{ route('customers.index') }}">Kembali</a>

</body>
</html>