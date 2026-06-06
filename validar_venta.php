<?php

$xml = new DOMDocument();
$xml->load("venta.xml");

if ($xml->validate()) {

    echo "<h2>XML válido según el DTD</h2>";

    $transaccion = $xml->getElementsByTagName("transaccion")->item(0)->nodeValue;
    $total = $xml->getElementsByTagName("total")->item(0)->nodeValue;
    $estado = $xml->getElementsByTagName("estado")->item(0)->nodeValue;

    echo "<p><b>Transacción:</b> $transaccion</p>";
    echo "<p><b>Total:</b> $total</p>";
    echo "<p><b>Estado:</b> $estado</p>";

    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <th>ID Producto</th>
            <th>Cantidad</th>
          </tr>";

    $productos = $xml->getElementsByTagName("producto");

    foreach ($productos as $producto) {

        $id = $producto->getElementsByTagName("id")->item(0)->nodeValue;
        $cantidad = $producto->getElementsByTagName("cantidad")->item(0)->nodeValue;

        echo "<tr>
                <td>$id</td>
                <td>$cantidad</td>
              </tr>";
    }

    echo "</table>";

} else {

    echo "<h2>XML NO válido</h2>";

}

?>