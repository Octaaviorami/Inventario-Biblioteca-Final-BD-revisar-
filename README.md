# Sistema de Inventario de Biblioteca

Sistema completo de gestión de inventario para bibliotecas desarrollado en PHP con MySQL y JavaScript.

## Características

- ✅ **Autenticación de usuarios** (Admin y Empleado)
- ✅ **Gestión de libros** (CRUD completo)
- ✅ **Gestión de categorías**
- ✅ **Sistema de préstamos**
- ✅ **Gestión de usuarios**
- ✅ **Dashboard con estadísticas**
- ✅ **API REST completa**
- ✅ **Interfaz moderna y responsive**

## Requisitos del Sistema

- **Servidor web**: Apache o Nginx
- **PHP**: 7.4 o superior
- **MySQL**: 5.7 o superior
- **Extensiones PHP**: PDO, PDO_MySQL

## Instalación

### 1. Configurar el servidor web

Coloca todos los archivos en tu directorio web (ej: `htdocs` para XAMPP, `www` para WAMP).

### 2. Configurar la base de datos

1. **Crear la base de datos**:
   - Abre phpMyAdmin o tu gestor de MySQL
   - Crea una nueva base de datos llamada `biblioteca_inventario`
   - Importa el archivo `database/schema.sql`

2. **Configurar conexión**:
   - Edita el archivo `config/database.php`
   - Modifica los datos de conexión según tu configuración:
     ```php
     private $host = "localhost";
     private $db_name = "biblioteca_inventario";
     private $username = "root"; // Tu usuario de MySQL
     private $password = ""; // Tu contraseña de MySQL
     ```

### 3. Verificar permisos

Asegúrate de que el servidor web tenga permisos de lectura en todos los archivos.

### 4. Acceder al sistema

1. Abre tu navegador
2. Ve a `http://localhost/tu-proyecto/`
3. Usa las credenciales por defecto:
   - **Admin**: username: `admin`, password: `admin123`
   - **Empleado**: username: `empleado`, password: `empleado123`

## Estructura del Proyecto

```
📁 inventario-biblioteca/
├── 📁 api/                    # API PHP
│   ├── auth.php              # Autenticación
│   ├── libros.php            # Gestión de libros
│   ├── prestamos.php         # Gestión de préstamos
│   ├── categorias.php        # Gestión de categorías
│   ├── usuarios.php          # Gestión de usuarios
│   └── dashboard.php         # Estadísticas
├── 📁 config/
│   └── database.php          # Configuración de BD
├── 📁 database/
│   └── schema.sql            # Esquema de la BD
├── 📁 js/
│   ├── main.js              # Lógica de login
│   └── api.js               # Cliente API
├── 📁 css/                   # Estilos
├── 📁 img/                   # Imágenes
├── index.html               # Página de login
├── admin.html               # Panel de administrador
├── empleado.html            # Panel de empleado
└── README.md                # Este archivo
```

## API Endpoints

### Autenticación
- `POST /api/auth.php` - Login de usuarios

### Libros
- `GET /api/libros.php` - Obtener todos los libros
- `POST /api/libros.php` - Crear nuevo libro
- `PUT /api/libros.php` - Actualizar libro
- `DELETE /api/libros.php` - Eliminar libro

### Préstamos
- `GET /api/prestamos.php` - Obtener préstamos
- `GET /api/prestamos.php?vencidos=1` - Préstamos vencidos
- `POST /api/prestamos.php` - Crear préstamo
- `PUT /api/prestamos.php` - Devolver libro

### Categorías
- `GET /api/categorias.php` - Obtener categorías
- `POST /api/categorias.php` - Crear categoría
- `PUT /api/categorias.php` - Actualizar categoría
- `DELETE /api/categorias.php` - Eliminar categoría

### Usuarios
- `GET /api/usuarios.php` - Obtener usuarios
- `POST /api/usuarios.php` - Crear usuario
- `PUT /api/usuarios.php` - Actualizar usuario
- `DELETE /api/usuarios.php` - Eliminar usuario

### Dashboard
- `GET /api/dashboard.php` - Estadísticas del sistema

## Funcionalidades por Rol

### Administrador
- ✅ Gestión completa de libros
- ✅ Gestión de categorías
- ✅ Gestión de usuarios
- ✅ Ver todos los préstamos
- ✅ Dashboard completo
- ✅ Estadísticas del sistema

### Empleado
- ✅ Ver libros disponibles
- ✅ Crear préstamos
- ✅ Devolver libros
- ✅ Ver préstamos activos
- ✅ Dashboard básico

## Seguridad

- ✅ Contraseñas hasheadas con `password_hash()`
- ✅ Consultas preparadas para prevenir SQL Injection
- ✅ Validación de datos en frontend y backend
- ✅ Headers CORS configurados
- ✅ Validación de roles

## Personalización

### Cambiar credenciales por defecto

1. Ve a phpMyAdmin
2. Selecciona la tabla `usuarios`
3. Modifica las contraseñas:
   ```sql
   UPDATE usuarios SET password = '$2y$10$tu_hash_aqui' WHERE username = 'admin';
   ```

### Agregar nuevas categorías

1. Ve a la sección "Categorías" en el panel de administrador
2. Usa el formulario para agregar nuevas categorías

### Modificar estilos

Edita los archivos CSS en la carpeta `css/` para personalizar la apariencia.

## Solución de Problemas

### Error de conexión a la base de datos
- Verifica que MySQL esté ejecutándose
- Revisa las credenciales en `config/database.php`
- Asegúrate de que la base de datos existe

### Error 404 en las APIs
- Verifica que el servidor web esté configurado correctamente
- Asegúrate de que PHP esté habilitado
- Revisa los logs del servidor web

### Problemas de permisos
- Asegúrate de que el servidor web tenga permisos de lectura
- En Linux: `chmod 755` para directorios, `chmod 644` para archivos

## Tecnologías Utilizadas

- **Backend**: PHP 7.4+, MySQL
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Base de datos**: MySQL 5.7+
- **APIs**: REST API con JSON
- **Seguridad**: PDO, password_hash()

## Licencia

Este proyecto es de uso libre para fines educativos y comerciales.

## Soporte

Para reportar bugs o solicitar nuevas funcionalidades, contacta al desarrollador.

---

**¡Sistema listo para usar!** 🚀 