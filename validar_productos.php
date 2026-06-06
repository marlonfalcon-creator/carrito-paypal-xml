<?php
session_start();

$xml = new DOMDocument();
$xml->load("productos.xml");

if (!$xml->validate()) {
    die("<h2>ERROR: El XML no cumple con el DTD</h2>");
}

$productos = $xml->getElementsByTagName("producto");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos XML + DTD</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <h1>Mi Tienda Virtual - XML + DTD</h1>

    <div>
        <a href="index.php">Inicio</a>

        <a href="carrito.php">
            Carrito
            (<?php
            echo isset($_SESSION['carrito'])
                ? array_sum(array_column($_SESSION['carrito'], 'cantidad'))
                : 0;
            ?>)
        </a>

        <a href="admin.php">Panel Admin CRUD</a>

        <a href="index.php">Volver a Tienda</a>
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

$imagenNode = $producto->getElementsByTagName("imagen")->item(0);

$imagen = $imagenNode
    ? $imagenNode->nodeValue
    : "https://via.placeholder.com/300";

?>

<div class="card">

    <img src="<?php echo $imagen; ?>"
         alt="<?php echo $nombre; ?>"
         style="width:100%; height:200px; object-fit:cover;">

    <h3><?php echo $nombre; ?></h3>

    <p><?php echo $descripcion; ?></p>

    <p>
        <strong>
            $<?php echo number_format((float)$precio, 2); ?>
        </strong>
    </p>

    <p style="font-size: 0.9em; color: <?php echo $stock > 0 ? '#28a745' : '#dc3545'; ?>">
        Stock disponible: <?php echo $stock; ?>
    </p>

    <p>
        Código XML: <?php echo $id; ?>
    </p>

    <?php if ($stock > 0): ?>
        <button class="btn">
            Producto XML Disponible
        </button>
    <?php else: ?>
        <button class="btn btn-danger" disabled>
            Agotado
        </button>
    <?php endif; ?>

</div>

<?php endforeach; ?>

</div>

</body>
</html>