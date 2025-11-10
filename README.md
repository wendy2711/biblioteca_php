# 📚 Bibliotech

**Bibliotech** es un sistema básico de gestión de libros desarrollado en **PHP con Programación Orientada a Objetos (POO)** y conexión a **MySQL**.  
Su propósito es permitir el control de libros disponibles, prestados y retornados dentro de una biblioteca, aplicando buenas prácticas de programación.

---

## 🌟 Características principales

-  Gestión completa de libros (agregar, eliminar, listar)
-  Control de préstamos y retornos de libros
-  Conexión a base de datos MySQL mediante clase `Database`
-  Uso de clases con encapsulación, abstracción y métodos personalizados
-  Interfaz visual sencilla y girly, con colores pastel y diseño limpio
-  Código estructurado en carpetas (clases, configuración, estilos)

---

## 🛠️ Tecnologías utilizadas

| Tecnología | Descripción |
|-------------|--------------|
| **PHP 8+** | Lenguaje principal para la lógica del sistema |
| **MySQL** | Base de datos relacional para almacenar los libros |
| **HTML5** | Estructura de la interfaz |
| **CSS3** | Diseño visual personalizado |
| **XAMPP** | Entorno local de desarrollo (Apache + MySQL) |

---


---

## 💾 Configuración de la base de datos

1. Abre **phpMyAdmin** desde XAMPP.  
2. Crea la base de datos:
   ```sql
   CREATE DATABASE bibliotech;
   USE bibliotech;

3. Creas la tabla

CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    categoria VARCHAR(50),
    disponible BOOLEAN DEFAULT TRUE
);

4. Configura las credenciales en config/config.php:

<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bibliotech');
?>

🚀 Cómo ejecutar el proyecto

Instala y ejecuta XAMPP.

Copia la carpeta bibliotech dentro de C:\xampp\htdocs\.

Inicia los módulos Apache y MySQL en XAMPP.

Abre tu navegador y escribe:

http://localhost/biblioteca_php/ o sino funciona http://localhost/bibliotech/ 


5. veras la interfaz de la biblioteca y podras comenzar a agregar, prestar, eliminar y retornar libros! 

👩‍💻 Autora
Wendy Hernandez
Proyecto realizado como parte de la guía de Programación Orientada a Objetos en PHP.