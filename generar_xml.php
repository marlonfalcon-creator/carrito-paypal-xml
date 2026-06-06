<?php
require 'config/conexion.php';

$xml = new DOMDocument('1.0', 'UTF-8');
$xml->formatOutput = true;

$dtd = $xml->implementation->createDocumentType(
    'productos',
    '',
    'productos.dtd'
);

$xml->appendChild($dtd);

$productosXML = $xml->createElement('productos');

$stmt = $pdo->query("SELECT * FROM productos");

while($p = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $producto = $xml->createElement('producto');

    $producto->setAttribute('id', 'P'.$p['id']);

    $producto->appendChild(
        $xml->createElement('nombre', $p['nombre'])
    );

    $producto->appendChild(
        $xml->createElement('descripcion', $p['descripcion'])
    );

    $producto->appendChild(
        $xml->createElement('precio', $p['precio'])
    );

    $producto->appendChild(
        $xml->createElement('stock', $p['stock'])
    );

    $productosXML->appendChild($producto);
}

$xml->appendChild($productosXML);

$xml->save('productos.xml');

echo "<h2>XML generado correctamente</h2>";
echo "<a href='productos.xml'>Ver XML</a>";
?>