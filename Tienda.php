<?php
/* ============================================
   tienda.php
   PÁGINA PRINCIPAL DE LA TIENDA
 
   Incluye:
   - funciones.php (require: obligatorio)
   - cabecera.php (require: obligatorio)
   - pie.php (require: obligatorio)
 
   OBSERVA:
   - No tiene <html>, <head> ni <body>
   - Todo eso viene de cabecera.php y pie.php
   - Las funciones vienen de funciones.php
   ============================================ */
 
require "Funciones.php";   // Carga las funciones
require "Cabecera.php";    // Carga el HTML de arriba
?>
 
<h1>🏪 Productos Disponibles</h1>
 
<?php
/* Array de productos de la tienda */
$productos = [
    ["nombre" => "Laptop Gaming",   "precio" => 1200, "stock" => 5],
    ["nombre" => "Mouse Inalámbrico", "precio" => 45,  "stock" => 0],
    ["nombre" => "Teclado Mecánico", "precio" => 85,   "stock" => 12],
    ["nombre" => "Monitor 4K",       "precio" => 400,  "stock" => 3],
];
 
/* Muestra cada producto */
foreach($productos as $producto) {
    $precioConDescuento = aplicarDescuento($producto["precio"]);
    $estadoStock = hayStock($producto["stock"]);
?>
    <div class="producto-card">
        <h2><?php echo $producto["nombre"]; ?></h2>
        <p>💰 Precio original: $<?php echo $producto["precio"]; ?></p>
        <p>🏷️ Con descuento (10%): $<?php echo $precioConDescuento; ?></p>
        <p><?php echo $estadoStock; ?></p>
    </div>
<?php } ?>
 
<h2>📊 Total sin descuento: $<?php echo calcularTotal($productos); ?></h2>
 
<?php require "Pie.php"; // Carga el HTML de abajo ?>