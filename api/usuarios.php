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

// Obtener todos los usuarios
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $query = "SELECT id, username, nombre, email, rol, fecha_creacion, activo FROM usuarios WHERE activo = 1 ORDER BY nombre";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $usuarios
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener usuarios: ' . $e->getMessage()
        ]);
    }
}

// Crear nuevo usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        $data = $_POST;
    }
    
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    $nombre = $data['nombre'] ?? '';
    $email = $data['email'] ?? '';
    $rol = $data['rol'] ?? 'empleado';
    
    if (empty($username) || empty($password) || empty($nombre) || empty($email)) {
        echo json_encode([
            'success' => false,
            'message' => 'Todos los campos son requeridos'
        ]);
        exit;
    }
    
    // Validar formato de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Formato de email inválido'
        ]);
        exit;
    }
    
    try {
        // Verificar si el username ya existe
        $query_check = "SELECT id FROM usuarios WHERE username = ?";
        $stmt_check = $db->prepare($query_check);
        $stmt_check->execute([$username]);
        
        if ($stmt_check->rowCount() > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'El nombre de usuario ya existe'
            ]);
            exit;
        }
        
        // Verificar si el email ya existe
        $query_check_email = "SELECT id FROM usuarios WHERE email = ?";
        $stmt_check_email = $db->prepare($query_check_email);
        $stmt_check_email->execute([$email]);
        
        if ($stmt_check_email->rowCount() > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'El email ya está registrado'
            ]);
            exit;
        }
        
        // Hash de la contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO usuarios (username, password, nombre, email, rol) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$username, $password_hash, $nombre, $email, $rol]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Usuario creado exitosamente',
            'id' => $db->lastInsertId()
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al crear usuario: ' . $e->getMessage()
        ]);
    }
}

// Actualizar usuario
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $id = $data['id'] ?? '';
    $username = $data['username'] ?? '';
    $nombre = $data['nombre'] ?? '';
    $email = $data['email'] ?? '';
    $rol = $data['rol'] ?? 'empleado';
    $password = $data['password'] ?? ''; // Opcional para actualización
    
    if (empty($id) || empty($username) || empty($nombre) || empty($email)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID, username, nombre y email son requeridos'
        ]);
        exit;
    }
    
    // Validar formato de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Formato de email inválido'
        ]);
        exit;
    }
    
    try {
        // Verificar si el username ya existe (excluyendo el usuario actual)
        $query_check = "SELECT id FROM usuarios WHERE username = ? AND id != ?";
        $stmt_check = $db->prepare($query_check);
        $stmt_check->execute([$username, $id]);
        
        if ($stmt_check->rowCount() > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'El nombre de usuario ya existe'
            ]);
            exit;
        }
        
        // Verificar si el email ya existe (excluyendo el usuario actual)
        $query_check_email = "SELECT id FROM usuarios WHERE email = ? AND id != ?";
        $stmt_check_email = $db->prepare($query_check_email);
        $stmt_check_email->execute([$email, $id]);
        
        if ($stmt_check_email->rowCount() > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'El email ya está registrado'
            ]);
            exit;
        }
        
        if (!empty($password)) {
            // Actualizar con nueva contraseña
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $query = "UPDATE usuarios SET username = ?, password = ?, nombre = ?, email = ?, rol = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$username, $password_hash, $nombre, $email, $rol, $id]);
        } else {
            // Actualizar sin cambiar contraseña
            $query = "UPDATE usuarios SET username = ?, nombre = ?, email = ?, rol = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$username, $nombre, $email, $rol, $id]);
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Usuario actualizado exitosamente'
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al actualizar usuario: ' . $e->getMessage()
        ]);
    }
}

// Eliminar usuario (marcar como inactivo)
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        parse_str(file_get_contents('php://input'), $data);
    }
    
    $id = $data['id'] ?? '';
    
    if (empty($id)) {
        echo json_encode([
            'success' => false,
            'message' => 'ID del usuario es requerido'
        ]);
        exit;
    }
    
    try {
        // Verificar si el usuario tiene préstamos activos
        $query_check = "SELECT COUNT(*) as total FROM prestamos WHERE usuario_id = ? AND estado = 'activo'";
        $stmt_check = $db->prepare($query_check);
        $stmt_check->execute([$id]);
        $result = $stmt_check->fetch(PDO::FETCH_ASSOC);
        
        if ($result['total'] > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'No se puede eliminar el usuario porque tiene préstamos activos'
            ]);
            exit;
        }
        
        $query = "UPDATE usuarios SET activo = 0 WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Usuario eliminado exitosamente'
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al eliminar usuario: ' . $e->getMessage()
        ]);
    }
}
?> 