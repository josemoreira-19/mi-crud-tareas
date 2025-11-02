# Estructura de la Base de Datos

## 📊 Diagrama de Tablas

```
usuarios
┌─────────────────┐
│ id              │ INT AUTO_INCREMENT (PK)
│ nombre          │ VARCHAR(100)
│ correo          │ VARCHAR(150) UNIQUE
│ contraseña      │ VARCHAR(255)
│ fecha_creacion  │ TIMESTAMP
└─────────────────┘
          ↑
          │
          │ id_usuario (FK)
          │
tareas    │
┌─────────────────┐
│ id              │ INT AUTO_INCREMENT (PK)
│ titulo          │ VARCHAR(255)
│ descripcion     │ TEXT
│ fecha_creacion  │ TIMESTAMP
│ fecha_limite    │ DATE
│ estado          │ ENUM
│ id_usuario      │ INT (FK)
└─────────────────┘
```

## 📝 Detalles de las Tablas

### Tabla: usuarios
Almacena la información de los usuarios registrados.

| Campo          | Tipo          | Descripción                    |
|----------------|---------------|--------------------------------|
| id             | INT           | Identificador único            |
| nombre         | VARCHAR(100)  | Nombre del usuario            |
| correo         | VARCHAR(150)  | Email (debe ser único)        |
| contraseña     | VARCHAR(255)  | Contraseña encriptada         |
| fecha_creacion | TIMESTAMP     | Fecha de registro             |

### Tabla: tareas
Almacena las tareas de los usuarios.

| Campo          | Tipo          | Descripción                    |
|----------------|---------------|--------------------------------|
| id             | INT           | Identificador único            |
| titulo         | VARCHAR(255)  | Título de la tarea            |
| descripcion    | TEXT          | Descripción detallada         |
| fecha_creacion | TIMESTAMP     | Fecha de creación             |
| fecha_limite   | DATE          | Fecha límite (opcional)       |
| estado         | ENUM          | pendiente/en progreso/completada |
| id_usuario     | INT           | FK a tabla usuarios           |

## 🔗 Relaciones
- Una tarea pertenece a un usuario (N:1)
- Un usuario puede tener múltiples tareas (1:N)
- Eliminación en cascada: al eliminar un usuario, se eliminan sus tareas

## 📌 Notas Importantes
1. Contraseñas:
   - Almacenadas con hash seguro
   - Nunca en texto plano
   - Usando password_hash()

2. Índices:
   - PKs: id en ambas tablas
   - UK: correo en usuarios
   - FK: id_usuario en tareas

3. Charset:
   - UTF8MB4 para soporte completo de caracteres
   - Incluye emojis y caracteres especiales