<?php
/* ============================================
   funciones.php
   Este archivo SOLO tiene funciones
   Sin HTML, sin echo, solo funciones
   ============================================ */
 
// Calcula el precio con descuento
function aplicarDescuento($precio, $porcentaje = 10) {
    $descuento = $precio * ($porcentaje / 100);
    return $precio - $descuento;
}
 
// Calcula el total del carrito
function calcularTotal($productos) {
    $total = 0;
    foreach($productos as $producto) {
        $total += $producto["precio"];
    }
    return $total;
}
 
// Verifica si hay stock disponible
function hayStock($stock) {
    if($stock > 0) {
        return "✅ En stock";
    } else {
        return "❌ Sin stock";
    }
}
?>