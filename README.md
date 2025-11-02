# 📋 Sistema de Gestión de Tareas (CRUD en PHP)

Sistema web completo para gestionar tareas personales, desarrollado con PHP 8+, MySQL, Bootstrap 5 y SweetAlert2. Incluye autenticación de usuarios, panel personalizado y todas las operaciones CRUD.

## ✨ Características Principales

### Autenticación y Seguridad
- Sistema completo de registro y login
- Contraseñas encriptadas con `password_hash()`
- Protección contra SQL injection
- Sesiones seguras

### Gestión de Tareas (CRUD)
- **C**reate: Añadir nuevas tareas con título, descripción y fecha límite
- **R**ead: Ver y buscar tareas con filtros y paginación
- **U**pdate: Modificar tareas existentes
- **D**elete: Eliminar tareas con confirmación

### Interfaz y Diseño
- Dashboard moderno y responsivo
- Temas con gradientes profesionales
- Animaciones suaves
- Alertas interactivas con SweetAlert2
- Compatible con móviles y tablets

## 🚀 Instalación Rápida

### Requisitos Previos
- PHP 8 o superior
- MySQL/MariaDB
- XAMPP (recomendado)

### Pasos
1. **Preparar archivos**
   ```
   Copia la carpeta 'CRUPparaAprender' en:
   C:\xampp\htdocs\
   ```

2. **Crear base de datos**
   
   Opción A - phpMyAdmin:
   - Abre http://localhost/phpmyadmin
   - Click en "Importar"
   - Selecciona `database.sql`
   - Click en "Importar"

   Opción B - PowerShell:
   ```powershell
   mysql -u root < "C:\xampp\htdocs\CRUPparaAprender\database.sql"
   ```

3. **Configurar conexión** (si es necesario)
   - Edita `includes/conexion.php`
   - Valores por defecto:
     ```php
     $DB_USER = 'root'
     $DB_PASS = ''
     $DB_NAME = 'tareas_app'
     ```

4. **Iniciar servicios**
   - Abre XAMPP Control Panel
   - Inicia Apache y MySQL

5. **Acceder al sistema**
   - Abre: http://localhost/CRUPparaAprender/
   - Serás redirigido al login
   - Crea una cuenta nueva o inicia sesión

## 📚 Documentación
Revisa la carpeta `documentacion/` para guías detalladas:
- `estructura_explicada.md`: Arquitectura y archivos
- `guia_usuario.md`: Manual de uso paso a paso
- `base_de_datos.md`: Estructura de tablas y relaciones

## 🛠️ Estructura del Proyecto
```
CRUPparaAprender/
├── includes/           # Conexión BD
├── assets/            # Recursos
│   ├── css/          # Estilos
│   └── js/           # JavaScript
├── documentacion/     # Guías y docs
└── *.php             # Archivos principales
```

## ⚡ Uso Rápido
1. Regístrate como nuevo usuario
2. Inicia sesión
3. En el dashboard:
   - "+ Nueva tarea" para crear
   - Usa filtros para buscar
   - Edita o elimina existentes
   - Marca como completadas

## 🔒 Notas de Seguridad
- Contraseñas: Siempre encriptadas
- SQL: Prepared statements
- Sesiones: Validación continua
- XSS: Datos escapados

## 🤝 Contribuir
1. Haz fork del proyecto
2. Crea rama para tu feature
3. Commit tus cambios
4. Push a la rama
5. Abre Pull Request

## 📝 Licencia
Código abierto para uso educativo y personal.

---
👥 Creado para aprender CRUD en PHP
📅 Última actualización: Noviembre 2025