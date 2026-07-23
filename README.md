# School Data Service

Aplicación web para la gestión de datos escolares (alumnos, cursos y asignaciones) construida con PHP siguiendo el patrón **MVC**, desplegada sobre servidor **LAMPP**.

## 📋 Descripción

School Data Service permite administrar de forma centralizada la información académica de un centro educativo: altas, bajas y edición de alumnos y cursos, así como la asignación de alumnos a cursos (y consultar, por ejemplo, qué cursos tiene un alumno o qué alumnos hay en un curso).

## 🚀 Funcionalidades

- **Alumnos**: listar, crear, editar y eliminar.
- **Cursos**: listar, crear, editar y eliminar.
- **Asignaciones**: crear y eliminar asignaciones alumno-curso, listar asignaciones, ver cursos de un alumno y alumnos de un curso.

## 🛠️ Stack tecnológico

**Frontend**
- HTML5
- CSS3
- Bootstrap

**Backend**
- PHP (patrón MVC: `controller/`, `Model/`, `views/`)
- MySQL

**Entorno**
- LAMPP (Linux, Apache, MySQL, PHP)

## 📁 Estructura del proyecto

```
school-data-service/
├── Model/          # Modelos (acceso y lógica de datos)
├── config/         # Configuración (conexión a la base de datos)
├── controller/      # Controladores (AlumnoController, CursoController, AsignacionController)
├── public/         # Vista pública / página de inicio
├── views/          # Vistas (formularios y listados)
└── index.php       # Punto de entrada y enrutador principal
```

## ⚙️ Instalación

1. Clona el repositorio dentro de la carpeta `htdocs` de tu instalación de LAMPP/XAMPP:
   ```bash
   cd /opt/lampp/htdocs   # o la ruta de tu htdocs
   git clone https://github.com/priscelis/school-data-service.git
   ```

2. Inicia los servicios de **Apache** y **MySQL** desde el panel de control de LAMPP.

3. Crea la base de datos e impórtale el script SQL del proyecto:
   <!-- TODO: confirmar nombre de la BD y si hay un archivo .sql para importar, o pegar aquí el script de creación de tablas (alumnos, cursos, asignaciones) -->
   ```sql
   CREATE DATABASE school_data_service;
   -- Importa aquí el archivo .sql con las tablas alumnos, cursos y asignaciones
   ```

4. Configura la conexión a la base de datos en `config/` con tus credenciales locales (usuario, contraseña, host, nombre de la BD).

5. Abre el proyecto en el navegador:
   ```
   http://localhost/school-data-service
   ```

## 🖼️ Capturas

<!-- TODO: añade aquí capturas de pantalla de la app -->

## 🎯 Motivación

Este proyecto fue desarrollado como práctica de arquitectura MVC en PHP puro, reforzando el manejo de rutas mediante un controlador central (`index.php`), la separación de responsabilidades entre modelo/vista/controlador, y el consumo de una base de datos relacional en MySQL.

## 📄 Licencia

<!-- TODO: añade la licencia si aplica -->
