<?php
/*
 * conexion.php
 * ------------------------------------------------------------------
 * Este archivo crea la conexión con la base de datos MySQL "nexus".
 * Todas las páginas que necesitan leer o guardar datos lo incluyen con
 * require "conexion.php"; así la conexión está escrita en un solo sitio
 * y, si cambia la contraseña, solo hay que tocarla aquí.
 *
 * Se usa PDO (PHP Data Objects), una forma de trabajar con bases de datos
 * en PHP que permite usar sentencias preparadas (más seguras).
 */

// try / catch: intentamos conectar y, si algo falla, se ejecuta el catch
try {
    // new PDO(cadena de conexión, usuario, contraseña)
    //  - mysql:host=localhost -> la base de datos está en este mismo ordenador (XAMPP)
    //  - dbname=nexus         -> nombre de la base de datos
    //  - charset=utf8mb4      -> para que tildes y ñ se guarden y lean bien
    //  - "jaime" / "1234"     -> usuario administrador de MySQL creado para la práctica
    //                            (el enunciado pide no conectarse nunca con root)
    $conexion = new PDO("mysql:host=localhost;dbname=nexus;charset=utf8mb4", "jaime", "1234");

    // Si una consulta falla, PDO lanzará una excepción (un error que podemos capturar con catch)
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Si no se ha podido conectar, se muestra el motivo y se detiene la página
    die("Error de conexión: " . $e->getMessage());
}
