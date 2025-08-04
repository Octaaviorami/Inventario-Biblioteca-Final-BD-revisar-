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

// Obtener todos los préstamos
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $query = "SELECT p.*, l.titulo as libro_titulo, l.autor as libro_autor, 
                         u.nombre as usuario_nombre, u.username as usuario_username
                  FROM prestamos p 
                  LEFT JOIN libros l ON p.libro_id = l.id 
                  LEFT JOIN usuarios u ON p.usuario_id = u.id 
                  ORDER BY p.fecha_prestamo DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $prestamos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $prestamos
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener préstamos: ' . $e->getMessage()
        ]);
    }
}

// Crear nuevo préstamo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        $data = $_POST;
    }
    
    $libro_id = $data['libro_id'] ?? '';
    $usuario_id = $data['usuario_id'] ?? '';
    $fecha_devolucion_esperada = $data['fecha_devolucion_esperada'] ?? '';
    $observaciones = $data['observaciones'] ?? '';
    
    if (empty($libro_id) || empty($usuario_id) || empty($fecha_devolucion_esperada)) {
        echo json_encode([
            'success' => false,
            'message' => 'Libro, usuario y fecha de devolución son requeridos'
        ]);
        exit;
    }
    
    try {
        // Verificar que el libro esté disponible
        $query_libro = "SELECT cantidad_disponible FROM libros WHERE id = ? AND activo = 1";
        $stmt_libro = $db->prepare($query_libro);
        $stmt_libro->execute([$libro_id]);
        $libro = $stmt_libro->fetch(PDO::FETCH_ASSOC);
        
        if (!$libro || $libro['cantidad_disponible'] <= 0) {
            echo json_encode([
                'success' => false,
                'message' => 'El libro no está disponible para préstamo'
            ]);
            exit;
        }
        
        // Iniciar transacción
        $db->beginTransaction();
        
        // Crear el préstamo
        $query_prestamo = "INSERT INTO prestamos (libro_id, usuario_id, fecha_devolucion_esperada, observaciones) 
                           VALUES (?, ?, ?, ?)";
        $stmt_prestamo = $db->prepare($query_prestamo);
        $stmt_prestamo->execute([$libro_id, $usuario_id, $fecha_devolucion_esperada, $observaciones]);
        
        // Actualizar cantidad disponible del libro
        $query_update = "UPDATE libros SET cantidad_disponible = cantidad_disponible - 1 WHERE id = ?";
        $stmt_update = $db->prepare($query_update);
        $stmt_update->execute([$libro_id]);
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Préstamo creado exitosamente',
            'id' => $db->lastInsertId()
        ]);
    } catch (PDOException $e) {
        $db->rollBack();
        echo json_encode([
            'success' => false,
            'message' => 'Error al crear préstamo: ' . $e->getMessage()
        ]);
    }
}

// Devolver libro (actualizar préstamo)
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $id = $data['id'] ?? '';
    $fecha_devolucion_real = $data['fecha_devolucion_real'] ?? date('Y-m-d H:i:s');
    $observaciones = $data['observaciones'] ?? '';
    
    if (empty($id)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID del préstamo es requerido'
        ]);
        exit;
    }
    
    try {
        // Obtener información del préstamo
        $query_prestamo = "SELECT libro_id, estado FROM prestamos WHERE id = ?";
        $stmt_prestamo = $db->prepare($query_prestamo);
        $stmt_prestamo->execute([$id]);
        $prestamo = $stmt_prestamo->fetch(PDO::FETCH_ASSOC);
        
        if (!$prestamo) {
            echo json_encode([
                'success' => false,
                'message' => 'Préstamo no encontrado'
            ]);
            exit;
        }
        
        if ($prestamo['estado'] === 'devuelto') {
            echo json_encode([
                'success' => false,
                'message' => 'El libro ya fue devuelto'
            ]);
            exit;
        }
        
        // Iniciar transacción
        $db->beginTransaction();
        
        // Actualizar préstamo
        $query_update_prestamo = "UPDATE prestamos SET 
                                 fecha_devolucion_real = ?, estado = 'devuelto', observaciones = ? 
                                 WHERE id = ?";
        $stmt_update_prestamo = $db->prepare($query_update_prestamo);
        $stmt_update_prestamo->execute([$fecha_devolucion_real, $observaciones, $id]);
        
        // Actualizar cantidad disponible del libro
        $query_update_libro = "UPDATE libros SET cantidad_disponible = cantidad_disponible + 1 WHERE id = ?";
        $stmt_update_libro = $db->prepare($query_update_libro);
        $stmt_update_libro->execute([$prestamo['libro_id']]);
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Libro devuelto exitosamente'
        ]);
    } catch (PDOException $e) {
        $db->rollBack();
        echo json_encode([
            'success' => false,
            'message' => 'Error al devolver libro: ' . $e->getMessage()
        ]);
    }
}

// Obtener préstamos vencidos
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['vencidos'])) {
    try {
        $query = "SELECT p.*, l.titulo as libro_titulo, l.autor as libro_autor, 
                         u.nombre as usuario_nombre, u.username as usuario_username
                  FROM prestamos p 
                  LEFT JOIN libros l ON p.libro_id = l.id 
                  LEFT JOIN usuarios u ON p.usuario_id = u.id 
                  WHERE p.estado = 'activo' AND p.fecha_devolucion_esperada < CURDATE()
                  ORDER BY p.fecha_devolucion_esperada ASC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $prestamos_vencidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $prestamos_vencidos
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener préstamos vencidos: ' . $e->getMessage()
        ]);
    }
}
?> 