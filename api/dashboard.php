<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stats = [];
        
        // Total de libros
        $query_libros = "SELECT COUNT(*) as total FROM libros WHERE activo = 1";
        $stmt_libros = $db->prepare($query_libros);
        $stmt_libros->execute();
        $stats['total_libros'] = $stmt_libros->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Libros disponibles
        $query_disponibles = "SELECT COUNT(*) as total FROM libros WHERE activo = 1 AND cantidad_disponible > 0";
        $stmt_disponibles = $db->prepare($query_disponibles);
        $stmt_disponibles->execute();
        $stats['libros_disponibles'] = $stmt_disponibles->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total de usuarios
        $query_usuarios = "SELECT COUNT(*) as total FROM usuarios WHERE activo = 1";
        $stmt_usuarios = $db->prepare($query_usuarios);
        $stmt_usuarios->execute();
        $stats['total_usuarios'] = $stmt_usuarios->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Préstamos activos
        $query_prestamos_activos = "SELECT COUNT(*) as total FROM prestamos WHERE estado = 'activo'";
        $stmt_prestamos_activos = $db->prepare($query_prestamos_activos);
        $stmt_prestamos_activos->execute();
        $stats['prestamos_activos'] = $stmt_prestamos_activos->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Préstamos vencidos
        $query_prestamos_vencidos = "SELECT COUNT(*) as total FROM prestamos WHERE estado = 'activo' AND fecha_devolucion_esperada < CURDATE()";
        $stmt_prestamos_vencidos = $db->prepare($query_prestamos_vencidos);
        $stmt_prestamos_vencidos->execute();
        $stats['prestamos_vencidos'] = $stmt_prestamos_vencidos->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total de categorías
        $query_categorias = "SELECT COUNT(*) as total FROM categorias WHERE activo = 1";
        $stmt_categorias = $db->prepare($query_categorias);
        $stmt_categorias->execute();
        $stats['total_categorias'] = $stmt_categorias->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Libros por categoría
        $query_libros_categoria = "SELECT c.nombre, COUNT(l.id) as total 
                                   FROM categorias c 
                                   LEFT JOIN libros l ON c.id = l.categoria_id AND l.activo = 1 
                                   WHERE c.activo = 1 
                                   GROUP BY c.id, c.nombre 
                                   ORDER BY total DESC";
        $stmt_libros_categoria = $db->prepare($query_libros_categoria);
        $stmt_libros_categoria->execute();
        $stats['libros_por_categoria'] = $stmt_libros_categoria->fetchAll(PDO::FETCH_ASSOC);
        
        // Préstamos recientes (últimos 10)
        $query_prestamos_recientes = "SELECT p.*, l.titulo as libro_titulo, l.autor as libro_autor, 
                                             u.nombre as usuario_nombre 
                                      FROM prestamos p 
                                      LEFT JOIN libros l ON p.libro_id = l.id 
                                      LEFT JOIN usuarios u ON p.usuario_id = u.id 
                                      ORDER BY p.fecha_prestamo DESC 
                                      LIMIT 10";
        $stmt_prestamos_recientes = $db->prepare($query_prestamos_recientes);
        $stmt_prestamos_recientes->execute();
        $stats['prestamos_recientes'] = $stmt_prestamos_recientes->fetchAll(PDO::FETCH_ASSOC);
        
        // Libros más prestados
        $query_libros_populares = "SELECT l.titulo, l.autor, COUNT(p.id) as total_prestamos 
                                   FROM libros l 
                                   LEFT JOIN prestamos p ON l.id = p.libro_id 
                                   WHERE l.activo = 1 
                                   GROUP BY l.id, l.titulo, l.autor 
                                   ORDER BY total_prestamos DESC 
                                   LIMIT 5";
        $stmt_libros_populares = $db->prepare($query_libros_populares);
        $stmt_libros_populares->execute();
        $stats['libros_populares'] = $stmt_libros_populares->fetchAll(PDO::FETCH_ASSOC);
        
        // Préstamos por mes (últimos 6 meses)
        $query_prestamos_mes = "SELECT DATE_FORMAT(fecha_prestamo, '%Y-%m') as mes, COUNT(*) as total 
                                FROM prestamos 
                                WHERE fecha_prestamo >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
                                GROUP BY DATE_FORMAT(fecha_prestamo, '%Y-%m') 
                                ORDER BY mes DESC";
        $stmt_prestamos_mes = $db->prepare($query_prestamos_mes);
        $stmt_prestamos_mes->execute();
        $stats['prestamos_por_mes'] = $stmt_prestamos_mes->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $stats
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
        ]);
    }
}
?> 