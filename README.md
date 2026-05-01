# Laboratorio 07 - Biblioteca Digital TECSUP

Aplicación web desarrollada en PHP con base de datos MySQL, como parte del curso de Desarrollo de Aplicaciones para Internet (DAI) - TECSUP 2022.

## Descripcion

Sistema de biblioteca digital que permite a los estudiantes de TECSUP acceder a bibliografía por medio de internet. Funciona como un catálogo de libros donde se pueden realizar las operaciones CRUD completas.

## Funcionalidades

- Listar todos los libros disponibles
- Agregar nuevos libros al catálogo
- Editar la información de un libro existente
- Eliminar libros del catálogo
- Acceder al libro digital mediante el enlace URL

## Atributos de cada libro

- Título
- Autor
- Año
- Editorial
- Especialidad
- URL del recurso digital

## Tecnologías utilizadas

- PHP 8
- MySQL / MariaDB
- XAMPP

## Como ejecutarlo

1. Tener XAMPP instalado con Apache y MySQL activos
2. Copiar la carpeta en `C:/xampp/htdocs/LAB07`
3. Crear la base de datos ejecutando el SQL en phpMyAdmin
4. Abrir en el navegador: `http://localhost/LAB07/index.php`