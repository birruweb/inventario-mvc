<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>

<body>
    <?php foreach ($productos as $producto):  ?>
        <div>
            <p><?= $producto['Id'] ?></p>
            <p><?= $producto['Nombre'] ?></p>
            <p><?= $producto['Descripcion'] ?? '' ?></p>
            <p><?= $producto['Precio'] ?? '' ?></p>
            <p><?= $producto['Stock'] ?? '' ?></p>
        </div>
    <?php endforeach ?>
</body>

</html>