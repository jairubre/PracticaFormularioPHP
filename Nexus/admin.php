<?php
/*
 * admin.php
 * ------------------------------------------------------------------
 * Panel de administración (solo para usuarios con rol 1).
 * - Muestra un menú con las operaciones del CRUD de usuarios:
 *   Crear (crear.php), Ver/Leer (esta página), Modificar (modificar.php)
 *   y Eliminar (eliminar.php).
 * - Muestra la lista de todos los usuarios de la base de datos con
 *   enlaces para modificar o eliminar cada uno.
 */

// Recuperamos la sesión para saber quién ha iniciado sesión
session_start();

// Solo pueden entrar los administradores
// Si no hay nadie con sesión iniciada, o su rol no es 1, se le manda al login.
// Así nadie puede entrar al panel escribiendo la dirección en el navegador.
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
    header("Location: loginPractica.php");
    exit;
}

// Incluimos la conexión con la base de datos
require "conexion.php";

try {
    // Recuperamos todos los usuarios (sin la contraseña)
    // Consulta preparada; se piden id, usuario y rol ordenados por id
    $stmt = $conexion->prepare("SELECT id, usuario, rol FROM usuarios ORDER BY id");
    $stmt->execute();

    // Guardamos el conjunto de datos en un array
    // fetchAll() devuelve todas las filas: cada elemento es un usuario
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error con la base de datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración - Nexus Pulse</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>Nexus <span>Pulse</span></h1>
        <!-- Saludo con el nombre del administrador que ha iniciado sesión -->
        <p class="intro">Panel de administración · Hola <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></p>

        <!-- Menú del CRUD -->
        <nav class="menu">
            <a class="boton" href="crear.php">Crear usuario</a>      <!-- Create -->
            <a class="boton" href="admin.php">Ver usuarios</a>       <!-- Read (esta página) -->
            <a class="boton" href="web.php">Ir al buscador</a>       <!-- Buscador de partidas -->
            <a class="boton" href="logout.php">Cerrar sesión</a>
        </nav>

        <!-- count() cuenta cuántos usuarios hay en el array -->
        <p class="resumen">Usuarios registrados: <strong><?php echo count($usuarios); ?></strong></p>

        <!-- Tabla con todos los usuarios -->
        <div class="tabla">
            <table>
                <tr><th>Id</th><th>Usuario</th><th>Rol</th><th>Acciones</th></tr>
                <!-- foreach recorre el array: en cada vuelta $usu es un usuario -->
                <?php foreach ($usuarios as $usu) { ?>
                    <tr>
                        <td><?php echo $usu['id']; ?></td>
                        <td><?php echo htmlspecialchars($usu['usuario']); ?></td>
                        <!-- El rol se guarda como 0 o 1; aquí se muestra con texto -->
                        <td><?php echo $usu['rol'] == 1 ? "Administrador" : "Usuario"; ?></td>
                        <td>
                            <!-- Los enlaces pasan el id del usuario por la URL (?id=...)
                                 para que la otra página sepa con qué usuario trabajar -->
                            <a href="modificar.php?id=<?php echo $usu['id']; ?>">Modificar</a> ·
                            <a href="eliminar.php?id=<?php echo $usu['id']; ?>">Eliminar</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </main>
</body>

</html>
