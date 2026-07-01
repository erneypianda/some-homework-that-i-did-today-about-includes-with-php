<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Tienda PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #1a1a2e;
            color: white;
            margin: 0;
            padding: 0;
        }
        nav {
            background: #e94560;
            padding: 15px 30px;
            display: flex;
            gap: 20px;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .contenido {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;

        }
        .producto-card {
            background: #16213e;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #4ecca3;
        }
        h1 { color: #f1c40f; }
        h2 { color: #4ecca3; }
    </style>
</head>
<body>
 
<nav>
    <a href="tienda.php">🏪 Tienda</a>
    <a href="carrito.php">🛒 Carrito</a>
</nav>
 
<div class="contenido">