// Lógica de login para el sistema de gestión de inventario
// Validación de credenciales y redirección según rol

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('login-form');
    const usernameInput = document.getElementById('login-username');
    const passwordInput = document.getElementById('login-password');
    const roleSelect = document.getElementById('login-rol');

    // Event listener para el formulario
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const username = usernameInput.value.trim();
        const password = passwordInput.value.trim();
        const role = roleSelect.value;

        // Validar campos
        if (!username || !password || !role) {
            showError('Por favor, completa todos los campos y selecciona un rol.');
            return;
        }

        // Mostrar carga
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Iniciando sesión...';
        submitBtn.disabled = true;

        try {
            // Llamar a la API de autenticación
            const response = await api.login(username, password, role);
            
            if (response.success) {
                // Guardar datos del usuario en localStorage
                localStorage.setItem('user', JSON.stringify(response.user));
                
                showSuccess(response.message);
                
                // Redirigir después de un breve delay
                setTimeout(() => {
                    window.location.href = response.redirect;
                }, 1000);
            } else {
                showError(response.message);
            }
        } catch (error) {
            showError('Error de conexión: ' + error.message);
        } finally {
            // Restaurar botón
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });

    // Event listeners para mejorar la experiencia de usuario
    usernameInput.addEventListener('focus', function() {
        this.style.borderColor = '#007bff';
    });

    usernameInput.addEventListener('blur', function() {
        this.style.borderColor = '#ddd';
    });

    passwordInput.addEventListener('focus', function() {
        this.style.borderColor = '#007bff';
    });

    passwordInput.addEventListener('blur', function() {
        this.style.borderColor = '#ddd';
    });

    roleSelect.addEventListener('focus', function() {
        this.style.borderColor = '#007bff';
    });

    roleSelect.addEventListener('blur', function() {
        this.style.borderColor = '#ddd';
    });

    // Validación en tiempo real
    function validateField(field, minLength = 1) {
        const value = field.value.trim();
        const isValid = value.length >= minLength;
        
        if (isValid) {
            field.style.borderColor = '#28a745';
        } else {
            field.style.borderColor = '#dc3545';
        }
        
        return isValid;
    }

    usernameInput.addEventListener('input', function() {
        validateField(this, 3);
    });

    passwordInput.addEventListener('input', function() {
        validateField(this, 6);
    });

    // Función para limpiar formulario
    function clearForm() {
        form.reset();
        [usernameInput, passwordInput, roleSelect].forEach(field => {
            field.style.borderColor = '#ddd';
        });
    }

    // Agregar botón de limpiar si no existe
    if (!document.querySelector('.clear-btn')) {
        const clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 'clear-btn';
        clearBtn.textContent = 'Limpiar';
        clearBtn.style.cssText = `
            background: #6c757d;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
        `;
        
        clearBtn.addEventListener('click', clearForm);
        form.appendChild(clearBtn);
    }

    // Funcionalidad para mostrar/ocultar contraseña
    const togglePasswordBtn = document.createElement('button');
    togglePasswordBtn.type = 'button';
    togglePasswordBtn.innerHTML = '<i class="fas fa-eye"></i>';
    togglePasswordBtn.style.cssText = `
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #666;
        cursor: pointer;
        padding: 5px;
    `;
    
    const passwordContainer = document.createElement('div');
    passwordContainer.style.position = 'relative';
    passwordInput.parentNode.insertBefore(passwordContainer, passwordInput);
    passwordContainer.appendChild(passwordInput);
    passwordContainer.appendChild(togglePasswordBtn);
    
    togglePasswordBtn.addEventListener('click', function() {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
}); 