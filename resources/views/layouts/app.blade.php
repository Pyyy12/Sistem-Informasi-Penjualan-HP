<!DOCTYPE html>
<html>
<head>
    <title>Penjualan HP</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Penjualan HP</a>

        <div>
            <a href="/products" class="btn btn-light">Produk</a>
            <a href="/sales" class="btn btn-warning">Penjualan</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>