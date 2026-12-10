<?php
/*
 * modificar.php
 * ------------------------------------------------------------------
 * Operación UPDATE del CRUD (solo administradores).
 * Se llega desde el panel con el id del usuario en la URL (modificar.php?id=3).
 * Permite cambiar el rol del usuario y, opcionalmente, su contraseña.
 * Integridad: un administrador no puede quitarse a sí mismo el rol, así
 * siempre queda al menos un administrador en la aplicación.
 */

session_start();

// Solo pueden entrar los administradores
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
    header("Location: loginPractica.php");
    exit;
}

require "conexion.php";

// Aviso que se mostrará y si es de error o de éxito
$mensaje = "";
$error = false;

// El id del usuario a modificar llega por la URL: modificar.php?id=3
// Si no llega ningún id, se usa 0 (que no existe en la tabla)
$id = $_GET['id'] ?? 0;

try {
    // Este bloque solo se ejecuta al pulsar "Guardar cambios"
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Nuevos datos elegidos en el formulario
        $rol = $_POST['rol'];
        $password = $_POST['password'];

        // Integridad: un administrador no puede quitarse a sí mismo el rol
        // (así siempre queda al menos un administrador)
        // Se compara el id del usuario que se modifica con el del admin conectado
        if ($id == $_SESSION['id'] && $rol == 0) {
            $mensaje = "No puedes quitarte a ti mismo el rol de administrador";
            $error = true;
        } else {
            // Cambiamos el rol
            $stmt = $conexion->prepare("UPDATE usuarios SET rol = :rol WHERE id = :id");
            $stmt->bindParam(':rol', $rol, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Si se ha escrito una contraseña nueva, la ciframos y la cambiamos
            // (si el campo se deja vacío, la contraseña actual no se toca)
            if ($password != "") {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conexion->prepare("UPDATE usuarios SET clave = :clave WHERE id = :id");
                $stmt->bindParam(':clave', $hash);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();
            }

            $mensaje = "Usuario modificado correctamente";
        }
    }

    // Cargamos los datos del usuario para rellenar el formulario
    // (se hace siempre, también después de guardar, para mostrar los datos actualizados)
    $stmt = $conexion->prepare("SELECT id, usuario, rol FROM usuarios WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    // Si el id no existe, $usuario valdrá false
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error con la base de datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar usuario - Nexus Pulse</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>Nexus <span>Pulse</span></h1>
        <p class="intro">Panel de administración · Modificar usuario</p>

        <!-- Aviso de resultado: verde si ha ido bien, rojo si hay error -->
        <?php if ($mensaje != "") { ?>
            <div class="aviso <?php if (!$error) echo 'exito'; ?>"><?php echo $mensaje; ?></div>
        <?php } ?>

        <!-- Si el usuario no existe se avisa; si existe se muestra el formulario -->
        <?php if (!$usuario) { ?>
            <div class="aviso">No existe ese usuario</div>
        <?php } else { ?>
            <!-- El formulario se envía a esta misma página manteniendo el id en la URL -->
            <form action="modificar.php?id=<?php echo $usuario['id']; ?>" method="POST">
                <fieldset>
                    <!-- Nombre del usuario que se está modificando -->
                    <legend><?php echo htmlspecialchars($usuario['usuario']); ?></legend>

                    <!-- Desplegable con el rol actual ya seleccionado ("selected") -->
                    <label class="campo" for="rol">Rol</label>
                    <select id="rol" name="rol">
                        <option value="0" <?php if ($usuario['rol'] == 0) echo 'selected'; ?>>Usuario (0)</option>
                        <option value="1" <?php if ($usuario['rol'] == 1) echo 'selected'; ?>>Administrador (1)</option>
                    </select>

                    <!-- Contraseña nueva (opcional) -->
                    <label class="campo" for="password">Nueva contraseña</label>
                    <input id="password" name="password" type="password">
                    <p class="ayuda">Déjala vacía para no cambiarla.</p>

                    <button type="submit">Guardar cambios</button>
                </fieldset>
            </form>
        <?php } ?>

        <a class="boton" href="admin.php">Volver al panel</a>
    </main>
</body>

</html>
