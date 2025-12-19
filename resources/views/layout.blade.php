<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catering Berkah</title>
    <style>
        body { font-family: Arial; margin: 0; }
        header { background: #0d6efd; color: white; padding: 15px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        .container { padding: 20px; }
        .menu { border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; }
        footer { background: #f2f2f2; text-align: center; padding: 10px; }
    </style>
</head>
<body>

<header>
    <h2>Catering Berkah</h2>
    <nav>
        <a href="/">Beranda</a>
        <a href="/menu">Menu</a>
        <a href="/kontak">Kontak</a>
    </nav>
</header>

<div class="container">
    @yield('content')
</div>

<footer>
    <p>© {{ date('Y') }} Catering Berkah</p>
</footer>

</body>
</html>
