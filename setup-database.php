<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

echo json_encode([
    'message' => 'Configuración de base de datos',
    'instructions' => [
        '1. Asegúrate de que MySQL esté ejecutándose',
        '2. Ejecuta el archivo database/schema.sql en phpMyAdmin o MySQL Workbench',
        '3. Verifica que las credenciales en config/database.php sean correctas'
    ],
    'database_config' => [
        'host' => 'localhost',
        'database' => 'biblioteca_inventario',
        'username' => 'root',
        'password' => '(vacío)'
    ],
    'next_steps' => [
        '1. Abre phpMyAdmin (http://localhost/phpmyadmin)',
        '2. Crea una nueva base de datos llamada "biblioteca_inventario"',
        '3. Importa el archivo database/schema.sql',
        '4. Prueba el login con admin/admin123'
    ]
]);
?> 