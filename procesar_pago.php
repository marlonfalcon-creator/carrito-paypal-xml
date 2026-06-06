<?php
session_start();
require 'config/conexion.php';

$json = file_get_contents('php://input');
$datos = json_decode($json, true);

if (is_array($datos) && !empty($_SESSION['carrito'])) {

    $id_transaccion = $datos['id_transaccion'];
    $total = $datos['total'];
    $estado = $datos['estado'];

    /* ==========================
       GENERAR XML DE LA VENTA
       ========================== */

    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    $dtd = $xml->implementation->createDocumentType(
        'venta',
        '',
        'venta.dtd'
    );

    $xml->appendChild($dtd);

    $venta = $xml->createElement('venta');

    $venta->appendChild(
        $xml->createElement('transaccion', $id_transaccion)
    );

    $venta->appendChild(
        $xml->createElement('total', $total)
    );

    $venta->appendChild(
        $xml->createElement('estado', $estado)
    );

    $productos = $xml->createElement('productos');

    foreach ($_SESSION['carrito'] as $id_producto => $item) {

        $producto = $xml->createElement('producto');

        $producto->appendChild(
            $xml->createElement('id', $id_producto)
        );

        $producto->appendChild(
            $xml->createElement('cantidad', $item['cantidad'])
        );

        $productos->appendChild($producto);
    }

    $venta->appendChild($productos);
    $xml->appendChild($venta);

    $xml->save('venta.xml');

    /* ==========================
       VALIDAR XML CON DTD
       ========================== */

    $validar = new DOMDocument();
    $validar->load('venta.xml');

    if (!$validar->validate()) {
        echo json_encode([
            'status' => 'error',
            'mensaje' => 'XML no válido'
        ]);
        exit;
    }

    /* ==========================
       GUARDAR VENTA
       ========================== */

    $stmt = $pdo->prepare(
        "INSERT INTO ventas (id_transaccion, total, estado)
         VALUES (?, ?, ?)"
    );

    $stmt->execute([
        $id_transaccion,
        $total,
        $estado
    ]);

    /* ==========================
       ACTUALIZAR STOCK
       ========================== */

    foreach ($_SESSION['carrito'] as $id_producto => $item) {

        $cantidad_comprada = $item['cantidad'];

        $stmt_stock = $pdo->prepare(
            "UPDATE productos
             SET stock = GREATEST(stock - ?, 0)
             WHERE id = ?"
        );

        $stmt_stock->execute([
            $cantidad_comprada,
            $id_producto
        ]);
    }

    /* ==========================
       LIMPIAR CARRITO
       ========================== */

    unset($_SESSION['carrito']);

    echo json_encode([
        'status' => 'success',
        'mensaje' => 'Venta registrada'
    ]);

} else {

    echo json_encode([
        'status' => 'error'
    ]);
}
?>