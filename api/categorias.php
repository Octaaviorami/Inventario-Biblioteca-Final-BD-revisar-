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

// Obtener todas las categorías
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $query = "SELECT * FROM categorias WHERE activo = 1 ORDER BY nombre";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $categorias
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener categorías: ' . $e->getMessage()
        ]);
    }
}

// Crear nueva categoría
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        $data = $_POST;
    }
    
    $nombre = $data['nombre'] ?? '';
    $descripcion = $data['descripcion'] ?? '';
    
    if (empty($nombre)) {
        echo json_encode([
            'success' => false,
            'message' => 'Nombre de la categoría es requerido'
        ]);
        exit;
    }
    
    try {
        $query = "INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$nombre, $descripcion]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Categoría agregada exitosamente',
            'id' => $db->lastInsertId()
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al agregar categoría: ' . $e->getMessage()
        ]);
    }
}

// Actualizar categoría
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $id = $data['id'] ?? '';
    $nombre = $data['nombre'] ?? '';
    $descripcion = $data['descripcion'] ?? '';
    
    if (empty($id) || empty($nombre)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID y nombre de la categoría son requeridos'
        ]);
        exit;
    }
    
    try {
        $query = "UPDATE categorias SET nombre = ?, descripcion = ? WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$nombre, $descripcion, $id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Categoría actualizada exitosamente'
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al actualizar categoría: ' . $e->getMessage()
        ]);
    }
}

// Eliminar categoría (marcar como inactiva)
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        parse_str(file_get_contents('php://input'), $data);
    }
    
    $id = $data['id'] ?? '';
    
    if (empty($id)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID de la categoría es requerido'
        ]);
        exit;
    }
    
    try {
        // Verificar si hay libros usando esta categoría
        $query_check = "SELECT COUNT(*) as total FROM libros WHERE categoria_id = ? AND activo = 1";
        $stmt_check = $db->prepare($query_check);
        $stmt_check->execute([$id]);
        $result = $stmt_check->fetch(PDO::FETCH_ASSOC);
        
        if ($result['total'] > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'No se puede eliminar la categoría porque tiene libros asociados'
            ]);
            exit;
        }
        
        $query = "UPDATE categorias SET activo = 0 WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Categoría eliminada exitosamente'
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al eliminar categoría: ' . $e->getMessage()
        ]);
    }
}
?> 