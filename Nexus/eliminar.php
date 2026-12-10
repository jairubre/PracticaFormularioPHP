<?php
/*
 * eliminar.php
 * ------------------------------------------------------------------
 * Operación DELETE del CRUD (solo administradores).
 * Se llega desde el panel con el id del usuario en la URL (eliminar.php?id=3).
 * 1. Primero muestra una confirmación ("¿Seguro que quieres eliminar...?").
 * 2. Al confirmar (POST), borra el usuario de la base de datos.
 * Integridad: un administrador no puede eliminarse a sí mismo, así
 * siempre queda al menos un administrador en la aplicación.
 */

session_start();

// Solo pueden entrar los administradores
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
    header("Location: loginPractica.php");
    exit;
}

require "conexion.php";

// Aviso que se mostrará, si es de error, y si ya se ha borrado el usuario
$mensaje = "";
$error = false;
$borrado = false;

// El id del usuario a eliminar llega por la URL: eliminar.php?id=3
$id = $_GET['id'] ?? 0;

try {
    // Buscamos el usuario para saber su nombre y si existe
    $stmt = $conexion->prepare("SELECT usuario FROM usuarios WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        // No hay ningún usuario con ese id
        $mensaje = "No existe ese usuario";
        $error = true;

    } elseif ($id == $_SESSION['id']) {
        // Integridad: un administrador no puede eliminarse a sí mismo
        // (así siempre queda al menos un administrador)
        $mensaje = "No puedes eliminar tu propio usuario";
        $error = true;

    } elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Se ha confirmado el borrado
        // (el borrado solo se hace por POST, nunca solo con abrir el enlace)
        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $mensaje = "Usuario eliminado correctamente";
        $borrado = true;
    }

} catch (PDOException $e) {
    die("Error con la base de datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar usuario - Nexus Pulse</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>Nexus <span>Pulse</span></h1>
        <p class="intro">Panel de administración · Eliminar usuario</p>

        <!-- Aviso de resultado: verde si ha ido bien, rojo si hay error -->
        <?php if ($mensaje != "") { ?>
            <div class="aviso <?php if (!$error) echo 'exito'; ?>"><?php echo $mensaje; ?></div>
        <?php } ?>

        <!-- La confirmación solo se muestra si no hay error y todavía no se ha borrado -->
        <?php if (!$error && !$borrado) { ?>
            <!-- Confirmación antes de borrar -->
            <!-- (int) convierte el id en número entero para que no se pueda meter otra cosa en la URL -->
            <form action="eliminar.php?id=<?php echo (int) $id; ?>" method="POST">
                <fieldset>
                    <legend>Confirmar</legend>
                    <p>¿Seguro que quieres eliminar al usuario <strong><?php echo htmlspecialchars($usuario['usuario']); ?></strong>?</p>
                    <!-- Botón rojo (clase "peligro") para confirmar el borrado -->
                    <button type="submit" class="peligro">Sí, eliminar</button>
                </fieldset>
            </form>
        <?php } ?>

        <a class="boton" href="admin.php">Volver al panel</a>
    </main>
</body>

</html>
