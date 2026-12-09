# Sistema de Inventario

Aplicación web desarrollada en PHP puro para la gestión básica de productos.

## Funcionalidades
- Registro de productos (nombre y cantidad).
- Visualización de productos con campos: ID, Producto, Cantidad, Estado y Fecha.

## Tecnologías utilizadas
- PHP
- CSS3
- MariaDB / MySQL
- XAMPP (Apache y MySQL)

## Requisitos previos
- XAMPP instalado.
- Navegador web (Chrome, Firefox, Edge, etc.) instalado.
- Gestor de base de datos (HeidiSQL, phpMyAdmin, etc.) instalado.

## Configuración
1. Mover la carpeta del proyecto a la ruta del servidor local:
   `C:/xampp/htdocs/inventario`
2. Iniciar los servicios de **Apache** y **MySQL** desde el panel de control de XAMPP.
3. Abrir HeidiSQL (o phpMyAdmin), crear una base de datos llamada `inventario` y luego importar el archivo `base_datos.sql`.
4. Abrir el navegador e ingresar a:
   `http://localhost/inventario`