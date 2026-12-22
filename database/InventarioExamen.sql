CREATE DATABASE InventarioExamen;
GO
USE InventarioExamen;
GO
CREATE TABLE Productos (
    Id INT IDENTITY(1,1) PRIMARY KEY,
    Nombre NVARCHAR(100) NOT NULL,
    Descripcion NVARCHAR(255) NULL,
    Precio DECIMAL(10,2) NOT NULL,
    Stock INT NOT NULL DEFAULT 0,
    FechaRegistro DATETIME DEFAULT GETDATE()
);

INSERT INTO Productos (Nombre, Descripcion, Precio, Stock) VALUES
('Monitor Acer', 'Monitor hdmi 1080p full hd', 3500.00, 15),
('Mouse Logitech', 'Mouse alambrico 1600dpi', 250.50, 40),
('Impresora lexmark', 'Impresora lexmark blanco y negro', 5400.20, 10),
('laptop dell 5440', 'laptop con 1tb de memoria 16 de ram y procesador i5', 8999.99, 30),
('Teclado logitech', 'teclado mecanico alambrico', 199.00, 40);
GO