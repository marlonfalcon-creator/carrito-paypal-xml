<?php

$xml = new DOMDocument();
$xml->load("productos.xml");

if (!$xml->validate()) {
    die("XML no válido según el DTD");
}

$productos = $xml->getElementsByTagName("producto");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda XML</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <h1>Mi Tienda Virtual XML + DTD</h1>

    <div>
        <a href="index.php">Volver a MySQL</a>
    </div>
</header>

<div class="contenedor">

<?php foreach ($productos as $producto): ?>

<?php

$id = $producto->getAttribute("id");

$nombre = $producto->getElementsByTagName("nombre")->item(0)->nodeValue;

$descripcion = $producto->getElementsByTagName("descripcion")->item(0)->nodeValue;

$precio = $producto->getElementsByTagName("precio")->item(0)->nodeValue;

$stock = $producto->getElementsByTagName("stock")->item(0)->nodeValue;

$imagen = $producto->getElementsByTagName("imagen")->item(0)->nodeValue;

?>

<div class="card">

    <img src="<?php echo $imagen; ?>" alt="<?php echo $nombre; ?>">

    <h3><?php echo $nombre; ?></h3>

    <p><?php echo $descripcion; ?></p>

    <p>
        <strong>
            $<?php echo number_format($precio, 2); ?>
        </strong>
    </p>

    <p style="color:green;">
        Stock disponible: <?php echo $stock; ?>
    </p>

    <p>
        Código XML: <?php echo $id; ?>
    </p>

</div>

<?php endforeach; ?>

</div>

</body>
</html>