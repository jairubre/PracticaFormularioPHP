<?php
/*
 * crear.php
 * ------------------------------------------------------------------
 * Operación CREATE del CRUD (solo administradores).
 * Formulario para dar de alta un usuario nuevo indicando su nombre,
 * su contraseña y su rol (0 = usuario, 1 = administrador).
 * - Comprueba que el nombre no exista ya (integridad: no hay duplicados).
 * - Cifra la contraseña con password_hash antes de guardarla.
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

// Solo se ejecuta al enviar el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recogemos los datos del formulario.
    // trim() quita los espacios del principio y del final del nombre.
    $identificador = trim($_POST['identificador']);
    $password = $_POST['password'];
    $rol = $_POST['rol'];

    try {
        // Comprobamos si ya existe ese usuario
        $stmt = $conexion->prepare("SELECT usuario FROM usuarios WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $identificador);
        $stmt->execute();

        // Si encuentra una fila, el nombre ya está cogido y no se inserta
        if ($stmt->fetch()) {
            $mensaje = "Ese usuario ya existe";
            $error = true;
        } else {
            // Ciframos la contraseña e insertamos el usuario
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // El id no se pone porque es AUTO_INCREMENT (lo asigna MySQL)
            $stmt = $conexion->prepare("INSERT INTO usuarios (usuario, clave, rol) VALUES (:usuario, :password, :rol)");
            $stmt->bindParam(':usuario', $identificador);
            $stmt->bindParam(':password', $hash);
            // PDO::PARAM_INT indica que el rol es un número entero
            $stmt->bindParam(':rol', $rol, PDO::PARAM_INT);
            $stmt->execute();

            $mensaje = "Usuario creado correctamente";
        }

    } catch (PDOException $e) {
        die("Error con la base de datos: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear usuario - Nexus Pulse</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>Nexus <span>Pulse</span></h1>
        <p class="intro">Panel de administración · Crear usuario</p>

        <!-- Aviso de resultado: verde si ha ido bien, rojo si hay error -->
        <?php if ($mensaje != "") { ?>
            <div class="aviso <?php if (!$error) echo 'exito'; ?>"><?php echo $mensaje; ?></div>
        <?php } ?>

        <!-- Formulario para el nuevo usuario, se envía a esta misma página -->
        <form action="crear.php" method="POST">
            <fieldset>
                <legend>Nuevo usuario</legend>

                <label class="campo" for="identificador">Usuario</label>
                <input id="identificador" name="identificador" type="text" maxlength="50" required>

                <label class="campo" for="password">Contraseña</label>
                <input id="password" name="password" type="password" required>

                <!-- Desplegable para elegir el rol: 0 usuario normal, 1 administrador -->
                <label class="campo" for="rol">Rol</label>
                <select id="rol" name="rol">
                    <option value="0">Usuario (0)</option>
                    <option value="1">Administrador (1)</option>
                </select>

                <button type="submit">Crear</button>
            </fieldset>
        </form>

        <a class="boton" href="admin.php">Volver al panel</a>
    </main>
</body>

</html>
