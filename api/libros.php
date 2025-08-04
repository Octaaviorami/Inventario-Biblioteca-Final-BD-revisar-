<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$database = new Database();
$db = $database->getConnection();

// Obtener todos los libros
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $query = "SELECT l.*, c.nombre as categoria_nombre 
                  FROM libros l 
                  LEFT JOIN categorias c ON l.categoria_id = c.id 
                  WHERE l.activo = 1 
                  ORDER BY l.titulo";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $libros = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $libros
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener libros: ' . $e->getMessage()
        ]);
    }
}

// Crear nuevo libro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        $data = $_POST;
    }
    
    $titulo = $data['titulo'] ?? '';
    $autor = $data['autor'] ?? '';
    $isbn = $data['isbn'] ?? '';
    $categoria_id = $data['categoria_id'] ?? null;
    $editorial = $data['editorial'] ?? '';
    $anio_publicacion = $data['anio_publicacion'] ?? null;
    $cantidad_total = $data['cantidad_total'] ?? 1;
    $cantidad_disponible = $data['cantidad_disponible'] ?? 1;
    $ubicacion = $data['ubicacion'] ?? '';
    
    if (empty($titulo) || empty($autor)) {
        echo json_encode([
            'success' => false,
            'message' => 'Título y autor son requeridos'
        ]);
        exit;
    }
    
    try {
        $query = "INSERT INTO libros (titulo, autor, isbn, categoria_id, editorial, anio_publicacion, cantidad_total, cantidad_disponible, ubicacion) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            $titulo, $autor, $isbn, $categoria_id, $editorial, 
            $anio_publicacion, $cantidad_total, $cantidad_disponible, $ubicacion
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Libro agregado exitosamente',
            'id' => $db->lastInsertId()
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al agregar libro: ' . $e->getMessage()
        ]);
    }
}

// Actualizar libro
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $id = $data['id'] ?? '';
    $titulo = $data['titulo'] ?? '';
    $autor = $data['autor'] ?? '';
    $isbn = $data['isbn'] ?? '';
    $categoria_id = $data['categoria_id'] ?? null;
    $editorial = $data['editorial'] ?? '';
    $anio_publicacion = $data['anio_publicacion'] ?? null;
    $cantidad_total = $data['cantidad_total'] ?? 1;
    $cantidad_disponible = $data['cantidad_disponible'] ?? 1;
    $ubicacion = $data['ubicacion'] ?? '';
    $estado = $data['estado'] ?? 'disponible';
    
    if (empty($id) || empty($titulo) || empty($autor)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID, título y autor son requeridos'
        ]);
        exit;
    }
    
    try {
        $query = "UPDATE libros SET 
                  titulo = ?, autor = ?, isbn = ?, categoria_id = ?, editorial = ?, 
                  anio_publicacion = ?, cantidad_total = ?, cantidad_disponible = ?, 
                  ubicacion = ?, estado = ? 
                  WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([
            $titulo, $autor, $isbn, $categoria_id, $editorial, 
            $anio_publicacion, $cantidad_total, $cantidad_disponible, 
            $ubicacion, $estado, $id
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Libro actualizado exitosamente'
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al actualizar libro: ' . $e->getMessage()
        ]);
    }
}

// Eliminar libro (marcar como inactivo)
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        parse_str(file_get_contents('php://input'), $data);
    }
    
    $id = $data['id'] ?? '';
    
    if (empty($id)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID del libro es requerido'
        ]);
        exit;
    }
    
    try {
        $query = "UPDATE libros SET activo = 0 WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Libro eliminado exitosamente'
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al eliminar libro: ' . $e->getMessage()
        ]);
    }
}
?> 