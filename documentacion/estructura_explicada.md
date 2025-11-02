# Documentación Detallada del CRUD de Tareas

## 📁 Estructura de Archivos

### 1. Archivos Principales
- `index.php`
  - Archivo inicial que redirige al login
  - Es el punto de entrada de la aplicación
  - Asegura que los usuarios no autenticados vayan al login

- `login.php`
  - Formulario de inicio de sesión
  - Valida credenciales contra la base de datos
  - Usa `password_verify()` para verificar contraseñas encriptadas
  - Crea sesión al autenticar correctamente
  - Diseño moderno con gradientes y Bootstrap 5

- `registro.php`
  - Formulario de registro de nuevos usuarios
  - Valida datos (correo único, contraseña segura)
  - Encripta contraseña con `password_hash()`
  - Crea nuevo usuario en la base de datos
  - Inicia sesión automáticamente tras registro exitoso

- `dashboard.php`
  - Panel principal después del login
  - Muestra lista de tareas del usuario
  - Incluye:
    * Búsqueda por título/descripción
    * Filtrado por estado
    * Paginación
    * Modal para crear nuevas tareas
    * Botones de editar/eliminar por tarea

- `agregar_tarea.php`
  - Procesa la creación de nuevas tareas
  - Valida datos del formulario
  - Inserta en la base de datos
  - Asocia tarea con usuario actual

- `editar_tarea.php`
  - Formulario y lógica para modificar tareas
  - Carga datos existentes en formulario
  - Actualiza en base de datos
  - Verifica que la tarea pertenezca al usuario

- `eliminar_tarea.php`
  - Elimina tareas específicas
  - Verifica propiedad de la tarea
  - Usa SweetAlert para confirmar
  - Redirecciona al dashboard

- `logout.php`
  - Cierra sesión del usuario
  - Destruye variables de sesión
  - Limpia cookies relacionadas
  - Redirecciona al login

### 2. Carpeta includes
- `conexion.php`
  - Configura conexión MySQL
  - Maneja errores de conexión
  - Define charset UTF-8
  - Variables de configuración BD

### 3. Carpeta assets
#### CSS (`assets/css/style.css`)
- Estilos personalizados
- Gradientes y animaciones
- Mejoras visuales sobre Bootstrap
- Diseño responsivo

#### JavaScript (`assets/js/scripts.js`)
- Confirmaciones con SweetAlert
- Validaciones del lado cliente
- Mejoras de interactividad

### 4. Archivos de Base de Datos
- `database.sql`
  - Script de creación de BD
  - Estructura de tablas
  - Configuración de charset
  - Relaciones y claves foráneas

## 🔒 Seguridad Implementada
1. Protección contra SQL Injection
   - Uso de prepared statements
   - Parámetros vinculados
   - Escape de datos

2. Seguridad de Contraseñas
   - Encriptación con `password_hash()`
   - Verificación segura
   - No almacenamiento en texto plano

3. Validaciones
   - Datos requeridos
   - Formatos de correo
   - Longitud de contraseñas
   - Permisos de usuario

4. Sesiones Seguras
   - Verificación en cada página
   - Tiempo de expiración
   - Limpieza al cerrar sesión