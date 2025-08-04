<?php
// Archivo de prueba para verificar la configuración del sistema

echo "<h1>Test de Configuración - Sistema de Biblioteca</h1>";

// Verificar PHP
echo "<h2>1. Verificación de PHP</h2>";
echo "Versión de PHP: " . phpversion() . "<br>";
echo "Extensiones requeridas:<br>";
$required_extensions = ['pdo', 'pdo_mysql', 'json'];
foreach ($required_extensions as $ext) {
    $status = extension_loaded($ext) ? "✅" : "❌";
    echo "$status $ext<br>";
}

// Verificar conexión a la base de datos
echo "<h2>2. Verificación de Base de Datos</h2>";
try {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "✅ Conexión a MySQL exitosa<br>";
        
        // Verificar tablas
        $tables = ['usuarios', 'libros', 'categorias', 'prestamos', 'lectores'];
        foreach ($tables as $table) {
            $query = "SHOW TABLES LIKE '$table'";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                echo "✅ Tabla '$table' existe<br>";
            } else {
                echo "❌ Tabla '$table' NO existe<br>";
            }
        }
        
        // Verificar datos de prueba
        $query = "SELECT COUNT(*) as total FROM usuarios";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "Usuarios en la base de datos: " . $result['total'] . "<br>";
        
    } else {
        echo "❌ Error al conectar con la base de datos<br>";
    }
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
}

// Verificar archivos de la API
echo "<h2>3. Verificación de Archivos API</h2>";
$api_files = [
    'api/auth.php',
    'api/libros.php',
    'api/prestamos.php',
    'api/categorias.php',
    'api/usuarios.php',
    'api/dashboard.php'
];

foreach ($api_files as $file) {
    if (file_exists($file)) {
        echo "✅ $file existe<br>";
    } else {
        echo "❌ $file NO existe<br>";
    }
}

// Verificar archivos JavaScript
echo "<h2>4. Verificación de Archivos Frontend</h2>";
$js_files = [
    'js/main.js',
    'js/api.js'
];

foreach ($js_files as $file) {
    if (file_exists($file)) {
        echo "✅ $file existe<br>";
    } else {
        echo "❌ $file NO existe<br>";
    }
}

// Test de API
echo "<h2>5. Test de API</h2>";
echo "<button onclick='testAPI()'>Probar API de Categorías</button>";
echo "<div id='api-result'></div>";

?>

<script>
async function testAPI() {
    const resultDiv = document.getElementById('api-result');
    resultDiv.innerHTML = 'Probando API...';
    
    try {
        const response = await fetch('api/categorias.php');
        const data = await response.json();
        
        if (data.success) {
            resultDiv.innerHTML = '✅ API funcionando correctamente. Categorías: ' + data.data.length;
        } else {
            resultDiv.innerHTML = '❌ Error en API: ' + data.message;
        }
    } catch (error) {
        resultDiv.innerHTML = '❌ Error de conexión: ' + error.message;
    }
}
</script>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h1 {
    color: #333;
    text-align: center;
}

h2 {
    color: #666;
    border-bottom: 2px solid #007bff;
    padding-bottom: 5px;
}

button {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background-color: #0056b3;
}

#api-result {
    margin-top: 10px;
    padding: 10px;
    border-radius: 5px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
}
</style> 