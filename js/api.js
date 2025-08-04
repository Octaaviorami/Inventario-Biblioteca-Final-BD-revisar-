// Configuración de la API
const API_BASE_URL = 'api/';

// Clase para manejar las llamadas a la API
class BibliotecaAPI {
    constructor() {
        this.baseURL = API_BASE_URL;
    }

    // Método genérico para hacer peticiones
    async request(endpoint, options = {}) {
        const url = this.baseURL + endpoint;
        
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json',
            },
        };

        const config = { ...defaultOptions, ...options };

        try {
            const response = await fetch(url, config);
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.message || 'Error en la petición');
            }
            
            return data;
        } catch (error) {
            console.error('Error en API:', error);
            throw error;
        }
    }

    // Autenticación
    async login(username, password, role) {
        return this.request('auth.php', {
            method: 'POST',
            body: JSON.stringify({ username, password, role })
        });
    }

    // Libros
    async getLibros() {
        return this.request('libros.php');
    }

    async createLibro(libroData) {
        return this.request('libros.php', {
            method: 'POST',
            body: JSON.stringify(libroData)
        });
    }

    async updateLibro(libroData) {
        return this.request('libros.php', {
            method: 'PUT',
            body: JSON.stringify(libroData)
        });
    }

    async deleteLibro(id) {
        return this.request('libros.php', {
            method: 'DELETE',
            body: JSON.stringify({ id })
        });
    }

    // Préstamos
    async getPrestamos() {
        return this.request('prestamos.php');
    }

    async getPrestamosVencidos() {
        return this.request('prestamos.php?vencidos=1');
    }

    async createPrestamo(prestamoData) {
        return this.request('prestamos.php', {
            method: 'POST',
            body: JSON.stringify(prestamoData)
        });
    }

    async devolverLibro(id, observaciones = '') {
        return this.request('prestamos.php', {
            method: 'PUT',
            body: JSON.stringify({ 
                id, 
                fecha_devolucion_real: new Date().toISOString(),
                observaciones 
            })
        });
    }

    // Categorías
    async getCategorias() {
        return this.request('categorias.php');
    }

    async createCategoria(categoriaData) {
        return this.request('categorias.php', {
            method: 'POST',
            body: JSON.stringify(categoriaData)
        });
    }

    async updateCategoria(categoriaData) {
        return this.request('categorias.php', {
            method: 'PUT',
            body: JSON.stringify(categoriaData)
        });
    }

    async deleteCategoria(id) {
        return this.request('categorias.php', {
            method: 'DELETE',
            body: JSON.stringify({ id })
        });
    }

    // Usuarios
    async getUsuarios() {
        return this.request('usuarios.php');
    }

    async createUsuario(usuarioData) {
        return this.request('usuarios.php', {
            method: 'POST',
            body: JSON.stringify(usuarioData)
        });
    }

    async updateUsuario(usuarioData) {
        return this.request('usuarios.php', {
            method: 'PUT',
            body: JSON.stringify(usuarioData)
        });
    }

    async deleteUsuario(id) {
        return this.request('usuarios.php', {
            method: 'DELETE',
            body: JSON.stringify({ id })
        });
    }

    // Dashboard
    async getDashboardStats() {
        return this.request('dashboard.php');
    }
}

// Instancia global de la API
const api = new BibliotecaAPI();

// Funciones de utilidad para mostrar mensajes
function showMessage(message, type = 'info') {
    const messageDiv = document.createElement('div');
    messageDiv.className = `alert alert-${type} alert-dismissible fade show`;
    messageDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insertar al inicio del body
    document.body.insertBefore(messageDiv, document.body.firstChild);
    
    // Auto-remover después de 5 segundos
    setTimeout(() => {
        if (messageDiv.parentNode) {
            messageDiv.remove();
        }
    }, 5000);
}

function showSuccess(message) {
    showMessage(message, 'success');
}

function showError(message) {
    showMessage(message, 'danger');
}

function showWarning(message) {
    showMessage(message, 'warning');
}

// Función para formatear fechas
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Función para validar formularios
function validateForm(formData, requiredFields) {
    const errors = [];
    
    requiredFields.forEach(field => {
        if (!formData[field] || formData[field].trim() === '') {
            errors.push(`El campo ${field} es requerido`);
        }
    });
    
    return errors;
}

// Función para cargar datos en una tabla
function loadTableData(apiCall, tableId, columns, actions = []) {
    const table = document.getElementById(tableId);
    if (!table) return;

    apiCall()
        .then(response => {
            if (response.success) {
                const tbody = table.querySelector('tbody');
                tbody.innerHTML = '';

                response.data.forEach(item => {
                    const row = document.createElement('tr');
                    
                    columns.forEach(column => {
                        const cell = document.createElement('td');
                        if (typeof column === 'string') {
                            cell.textContent = item[column] || '';
                        } else if (typeof column === 'function') {
                            cell.innerHTML = column(item);
                        }
                        row.appendChild(cell);
                    });

                    // Agregar acciones
                    if (actions.length > 0) {
                        const actionsCell = document.createElement('td');
                        actions.forEach(action => {
                            const button = document.createElement('button');
                            button.className = `btn btn-sm btn-${action.type || 'primary'} me-1`;
                            button.textContent = action.text;
                            button.onclick = () => action.onClick(item);
                            actionsCell.appendChild(button);
                        });
                        row.appendChild(actionsCell);
                    }

                    tbody.appendChild(row);
                });
            } else {
                showError(response.message);
            }
        })
        .catch(error => {
            showError('Error al cargar datos: ' + error.message);
        });
}

// Función para limpiar formularios
function clearForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.reset();
        // Limpiar clases de validación
        form.querySelectorAll('.is-invalid').forEach(element => {
            element.classList.remove('is-invalid');
        });
    }
}

// Función para obtener datos de un formulario
function getFormData(formId) {
    const form = document.getElementById(formId);
    if (!form) return {};

    const formData = new FormData(form);
    const data = {};
    
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    return data;
}

// Exportar para uso global
window.BibliotecaAPI = BibliotecaAPI;
window.api = api;
window.showSuccess = showSuccess;
window.showError = showError;
window.showWarning = showWarning;
window.formatDate = formatDate;
window.validateForm = validateForm;
window.loadTableData = loadTableData;
window.clearForm = clearForm;
window.getFormData = getFormData; 