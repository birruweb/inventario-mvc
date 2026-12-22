# Inventario de Productos
CRUD de productos en PHP con MVC, POO y SQL Server.

## Requisitos

- PHP 8 o superior
- SQL Server (la edición Express funciona)
- Microsoft ODBC Driver 17 o 18 for SQL Server
- Extensión `pdo_sqlsrv` habilitada en PHP

Probado con PHP 8.4, SQL Server 2025 Express y ODBC Driver 17.

## Instalación

1. Clonar el repositorio:
   ```
   git clone https://github.com/birruweb/inventario-mvc.git
   ```
2. Abrir `database/InventarioExamen.sql` en SQL Server Management Studio y ejecutarlo. Crea la base de datos, la tabla `Productos` y 5 registros de prueba.
3. Revisar los datos de conexión en `config/config.php`. Por defecto usa `localhost\SQLEXPRESS` con autenticación de Windows (usuario y contraseña vacíos).

## Ejecución

Desde la carpeta del proyecto:

```
php -S localhost:8000
```

Y abrir `http://localhost:8000` en el navegador.