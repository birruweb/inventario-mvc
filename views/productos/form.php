<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4" style="max-width: 600px">

    <h1><?= $producto['Id'] ? 'Editar producto' : 'Nuevo producto' ?></h1>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Nombre *</label>
        <input type="text" name="nombre" class="form-control mb-2" 
               value="<?= htmlspecialchars($_POST['nombre'] ?? $producto['Nombre']) ?>">

        <label>Descripción</label>
        <input type="text" name="descripcion" class="form-control mb-2"
               value="<?= htmlspecialchars($_POST['descripcion'] ?? $producto['Descripcion'] ?? '') ?>">

        <label>Precio *</label>
        <input type="number" step="0.01" name="precio" class="form-control mb-2" 
               value="<?= htmlspecialchars($_POST['precio'] ?? $producto['Precio']) ?>">

        <label>Stock *</label>
        <input type="number" name="stock" class="form-control mb-3"
               value="<?= htmlspecialchars($_POST['stock'] ?? $producto['Stock']) ?>">

        <button class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>

</body>
</html>