<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-4">

    <h1>Productos</h1>

    <a href="index.php?accion=crear" class="btn btn-primary mb-3">Nuevo producto</a>

    <table class="table table-bordered">
        <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>...</th>
        </tr>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= $p['Id'] ?></td>
                <td><?= htmlspecialchars($p['Nombre']) ?></td>
                <td><?= htmlspecialchars($p['Descripcion'] ?? '') ?></td>
                <td>$<?= number_format($p['Precio'], 2) ?></td>
                <td><?= $p['Stock'] ?></td>
                <td>
                    <a href="index.php?accion=editar&id=<?= $p['Id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    
                    <form method="post" action="index.php?accion=eliminar" style="display:inline"
                        onsubmit="return confirm('¿Eliminar este producto?')">
                        <input type="hidden" name="id" value="<?= $p['Id'] ?>">
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>

            </tr>
        <?php endforeach; ?>
    </table>

</body>

</html>