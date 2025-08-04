-- Esquema de la base de datos para sistema de inventario de biblioteca
CREATE DATABASE IF NOT EXISTS biblioteca_inventario;
USE biblioteca_inventario;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    rol ENUM('admin', 'empleado') DEFAULT 'empleado',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla de categorías de libros
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla de libros
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    categoria_id INT,
    editorial VARCHAR(100),
    anio_publicacion INT,
    cantidad_total INT DEFAULT 1,
    cantidad_disponible INT DEFAULT 1,
    ubicacion VARCHAR(100),
    estado ENUM('disponible', 'prestado', 'mantenimiento', 'perdido') DEFAULT 'disponible',
    fecha_ingreso TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Tabla de préstamos
CREATE TABLE prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libro_id INT NOT NULL,
    usuario_id INT NOT NULL,
    fecha_prestamo TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_devolucion_esperada DATE NOT NULL,
    fecha_devolucion_real TIMESTAMP NULL,
    estado ENUM('activo', 'devuelto', 'vencido') DEFAULT 'activo',
    observaciones TEXT,
    FOREIGN KEY (libro_id) REFERENCES libros(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de visitantes/lectores
CREATE TABLE lectores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    telefono VARCHAR(20),
    direccion TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE
);

-- Insertar datos de ejemplo
INSERT INTO usuarios (username, password, nombre, email, rol) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador', 'admin@biblioteca.com', 'admin'),
('empleado', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Empleado', 'empleado@biblioteca.com', 'empleado');

INSERT INTO categorias (nombre, descripcion) VALUES
('Ficción', 'Novelas y cuentos de ficción'),
('No Ficción', 'Libros informativos y educativos'),
('Ciencia', 'Libros de ciencia y tecnología'),
('Historia', 'Libros de historia y biografías'),
('Literatura', 'Clásicos de la literatura');

INSERT INTO libros (titulo, autor, isbn, categoria_id, editorial, anio_publicacion, cantidad_total, cantidad_disponible, ubicacion) VALUES
('Don Quijote', 'Miguel de Cervantes', '978-84-376-0494-7', 5, 'Cátedra', 1605, 3, 3, 'Estante A-1'),
('Cien años de soledad', 'Gabriel García Márquez', '978-84-397-2077-5', 1, 'Real Academia Española', 1967, 2, 2, 'Estante A-2'),
('El Principito', 'Antoine de Saint-Exupéry', '978-84-376-0494-8', 1, 'Salamandra', 1943, 4, 4, 'Estante B-1'),
('Breve historia del tiempo', 'Stephen Hawking', '978-84-397-2077-6', 3, 'Crítica', 1988, 2, 2, 'Estante C-1'); 