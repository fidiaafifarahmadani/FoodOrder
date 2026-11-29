<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodOrder - Sistem Pemesanan Makanan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #333;
        }

        header {
            background: #e85d04;
            color: white;
            padding: 30px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 36px;
        }

        header p {
            margin-bottom: 0;
        }

        main {
            max-width: 1000px;
            margin: 35px auto;
            padding: 20px;
        }

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .menu-card h3 {
            margin-top: 0;
            color: #e85d04;
        }

        .menu-card a {
            display: inline-block;
            background: #e85d04;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }

        .menu-card a:hover {
            background: #c94d00;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>

<body>

    <header>
        <h1>FoodOrder</h1>
        <p>Sistem Pemesanan Makanan</p>
    </header>

    <main>
        <h2>Dashboard</h2>
        <p>Selamat datang di aplikasi FoodOrder. Silakan pilih pengelolaan data:</p>

        <div class="menu-container">

            <div class="menu-card">
                <h3>Data Kategori</h3>
                <p>Kelola kategori makanan.</p>
                <a href="{{ route('categories.index') }}">Buka</a>
            </div>

            <div class="menu-card">
                <h3>Menu Makanan</h3>
                <p>Kelola daftar menu dan harga makanan.</p>
                <a href="{{ route('menus.index') }}">Buka</a>
            </div>

            <div class="menu-card">
                <h3>Data Pelanggan</h3>
                <p>Kelola informasi pelanggan.</p>
                <a href="{{ route('customers.index') }}">Buka</a>
            </div>

            <div class="menu-card">
                <h3>Data Pesanan</h3>
                <p>Kelola transaksi pemesanan.</p>
                <a href="{{ route('orders.index') }}">Buka</a>
            </div>

            <div class="menu-card">
                <h3>Detail Pesanan</h3>
                <p>Kelola rincian menu dalam pesanan.</p>
                <a href="{{ route('order-details.index') }}">Buka</a>
            </div>

            <div class="menu-card">
                <h3>Pembayaran</h3>
                <p>Kelola informasi pembayaran.</p>
                <a href="{{ route('payments.index') }}">Buka</a>
            </div>

        </div>
    </main>

    <footer>
        <p>&copy; 2026 FoodOrder - Sistem Pemesanan Makanan</p>
    </footer>

</body>
</html>