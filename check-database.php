<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        echo json_encode([
            'success' => false,
            'message' => 'No se pudo conectar a la base de datos',
            'error' => 'Conexión fallida'
        ]);
        exit;
    }
    
    // Verificar si la tabla usuarios existe
    $stmt = $db->query("SHOW TABLES LIKE 'usuarios'");
    $tableExists = $stmt->rowCount() > 0;
    
    if (!$tableExists) {
        echo json_encode([
            'success' => false,
            'message' => 'La tabla usuarios no existe',
            'suggestion' => 'Ejecuta el archivo database/schema.sql para crear la base de datos'
        ]);
        exit;
    }
    
    // Verificar usuarios en la base de datos
    $stmt = $db->query("SELECT id, username, nombre, rol, activo FROM usuarios");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'message' => 'Base de datos conectada correctamente',
        'database_info' => [
            'table_exists' => $tableExists,
            'total_users' => count($usuarios),
            'users' => $usuarios
        ]
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error en la base de datos: ' . $e->getMessage(),
        'error_code' => $e->getCode()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error general: ' . $e->getMessage()
    ]);
}
?> 