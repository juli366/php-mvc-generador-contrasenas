# Generador de Contraseñas — PHP MVC

Aplicación web que genera contraseñas seguras con opciones configurables: longitud, tipos de caracteres y copiado al portapapeles.

## Características

- Configuración de longitud (8–64 caracteres)
- Toggles para incluir mayúsculas, minúsculas, números y símbolos
- Indicador visual de fortaleza de la contraseña
- Botón para copiar al portapapeles
- Generación instantánea sin recargar la página

## Stack

- PHP 8.x (sin frameworks)
- Arquitectura MVC
- Bootstrap 5.3 + Bootstrap Icons (CDN)

---

## Requisitos

### PHP 8.x

#### Windows
1. Descarga [XAMPP](https://www.apachefriends.org/) o [PHP standalone](https://windows.php.net/download/)
2. Con XAMPP: inicia el panel de control y activa Apache
3. Con PHP standalone: agrégalo al `PATH` del sistema

#### Linux (Ubuntu/Debian)
```bash
sudo apt update
sudo apt install php8.3 -y
php --version
```

#### macOS
```bash
brew install php
php --version
```

---

## Instalación y ejecución

```bash
# 1. Clona el repositorio
git clone https://github.com/juli366/php-mvc-generador-contrasenas.git
cd php-mvc-generador-contrasenas

# 2. Inicia el servidor de desarrollo
php -S localhost:8002

# 3. Abre en el navegador
# http://localhost:8002
```

> **Nota:** Esta aplicación no requiere base de datos.

## Estructura del proyecto

```
php-mvc-generador-contrasenas/
├── index.php                      # Front controller / router
├── controllers/
│   └── ContrasenaController.php
├── models/
│   └── ContrasenaModel.php
└── views/
    ├── layout/
    │   ├── header.php
    │   └── footer.php
    └── contrasena/
        └── index.php
```
