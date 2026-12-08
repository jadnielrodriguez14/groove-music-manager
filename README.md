# Groove Music Center Manager

Sistema web de gestión de inventario de guitarras para una tienda de música. Permite a los empleados iniciar sesión, consultar el inventario, registrar guitarras nuevas, editarlas, eliminarlas y cambiar su propia contraseña.

- **Aplicación en línea:** https://groovemusicmanager.42web.io/login.php
- **Autor:** Jadniel Rodríguez Viera
- **Curso:** Web Development Full Stack, Universidad Interamericana de Puerto Rico, Recinto de Fajardo
- **Profesora:** Profa. Donato Cintrón

## Tecnologías

| Capa | Tecnología |
|---|---|
| Frontend | HTML5, CSS3, JavaScript (sin frameworks) |
| Backend | PHP 8 (PDO) |
| Base de datos | MySQL (InnoDB, utf8mb4) |
| Autenticación | Sesiones de PHP, `password_hash` / `password_verify` |
| Despliegue | InfinityFree (hosting compartido, PHP + MySQL) |

## Estructura del proyecto

El proyecto es una aplicación PHP renderizada en el servidor, así que la interfaz y la lógica conviven en los mismos archivos `.php`. Esta es la correspondencia con las carpetas `/frontend` y `/backend` que pide el curso:

```
GrooveMusicManager/
├── README.md
├── css/
│   └── styles.css          # FRONTEND: estilos
├── js/
│   └── app.js              # FRONTEND: comportamiento en el navegador
├── index.php               # Dashboard                      (vista + consultas)
├── guitars.php             # Inventario (Read)              (vista + consulta)
├── new.php                 # Agregar guitarra (Create)      (formulario + INSERT)
├── edit.php                # Editar guitarra (Update)       (formulario + UPDATE)
├── delete.php              # Eliminar guitarra (Delete)     (solo POST)
├── settings.php            # Perfil y cambio de contraseña
├── login.php               # Inicio de sesión
├── logout.php              # Cierre de sesión
├── auth.php                # BACKEND: protección de rutas
└── database/
    ├── db.php              # BACKEND: conexión PDO a MySQL
    └── schema.sql          # BACKEND: script de creación de la BD
```

- **Frontend:** `css/`, `js/` y el HTML de cada página.
- **Backend:** el PHP de cada página, `auth.php` y la carpeta `database/`.

## Requisitos

- PHP 8.0 o superior con la extensión `pdo_mysql`
- MySQL 8 o superior
- Un navegador actual

## Instalación en local (macOS)

```bash
brew install php mysql
brew services start mysql
```

1. Crear la base de datos y las tablas:
   ```bash
   mysql -u root < database/schema.sql
   ```
2. Revisar los datos de conexión en `database/db.php` (en local: `localhost`, base `groovemusic`, usuario `root`, contraseña vacía).
3. Crear un usuario para iniciar sesión (cambiar el correo y la contraseña):
   ```bash
   php -r 'require "database/db.php"; $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)")->execute(["Nombre Apellido", "correo@ejemplo.com", password_hash("TU_CONTRASEÑA", PASSWORD_DEFAULT)]);'
   ```
4. Iniciar el servidor de desarrollo:
   ```bash
   php -S localhost:8000
   ```
5. Abrir http://localhost:8000/login.php

## Despliegue en InfinityFree

1. Crear una base de datos desde el panel (**MySQL Databases**) y anotar servidor, nombre, usuario y contraseña.
2. En phpMyAdmin, importar `database/schema.sql` **sin** las instrucciones `CREATE DATABASE` y `USE`.
3. Insertar el primer usuario con un hash generado con `password_hash`.
4. Editar `database/db.php` en el servidor con los datos del hosting.
5. Subir los archivos al directorio del dominio (`htdocs`). No subir `schema.sql`.

> Los datos reales de conexión **no** se incluyen en el repositorio.

## Seguridad aplicada

- Consultas preparadas (PDO) en todas las operaciones con la base de datos.
- Contraseñas almacenadas con `password_hash`, verificadas con `password_verify`.
- Salida escapada con `htmlspecialchars` para evitar XSS.
- Protección de rutas con `auth.php` y cierre de sesión que destruye la sesión.
- Eliminación solo mediante POST, con confirmación en el navegador.

## Documentación adicional

Manual de usuario, documentación técnica y documento del proyecto se entregan por separado en formato PDF.
