<?php
/* ============================================
   carrito.php
   SEGUNDA PÁGINA - EL CARRITO

   OBSERVA:
   - Incluye los MISMOS archivos que tienda.php
   - La cabecera y el pie son IDÉNTICOS
   - Sin repetir código
   ============================================ */

require "Funciones.php";
require "Cabecera.php";
?>

<h1>🛒 Mi Carrito</h1>

<?php
$carrito = [
    ["nombre" => "Laptop Gaming",    "precio" => 1200],
    ["nombre" => "Teclado Mecánico", "precio" => 85],
];

foreach($carrito as $producto) { ?>
    <div class="producto-card">
        <p><?php echo $producto["nombre"]; ?> - 
           $<?php echo $producto["precio"]; ?></p>
    </div>
<?php } ?>

<h2>💰 Total: $<?php echo calcularTotal($carrito); ?></h2>
<h2>🏷️ Total con descuento 15%: $<?php echo aplicarDescuento(calcularTotal($carrito), 15); ?></h2>

<?php require "Pie.php"; ?>