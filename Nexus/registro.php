<?php
/*
 * registro.php
 * ------------------------------------------------------------------
 * Página pública para que una persona cree su propia cuenta.
 * 1. Comprueba que el nombre de usuario no exista ya en la base de datos.
 * 2. Cifra la contraseña con password_hash antes de guardarla.
 * 3. Inserta el usuario nuevo con rol 0 (usuario normal, no administrador).
 * Los administradores solo se pueden crear desde el panel (crear.php).
 */

// Incluimos la conexión con la base de datos (crea la variable $conexion)
require "conexion.php";

// Texto del aviso que se mostrará (vacío = no se muestra nada)
$mensaje = "";
// Indica si el aviso es de error (true) o de éxito (false)
$error = false;

// Solo se ejecuta cuando se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recogemos lo escrito en el formulario
    $usuario = $_POST['usuario'];
    $clave   = $_POST['clave'];

    try {
        //Comprobamos si ya existe ese usuario
        // Consulta preparada con el marcador :usuario
        $stmt = $conexion->prepare("SELECT usuario FROM usuarios WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();

        // Si fetch() devuelve una fila, el nombre ya está cogido
        if ($stmt->fetch()) {
            $mensaje = "Ese usuario ya existe";
            $error = true;
        } else {
            //Ciframos la contraseña con hash
            // password_hash genera un texto cifrado (empieza por $2y$...) imposible de descifrar.
            // En la base de datos nunca se guarda la contraseña real.
            $hash = password_hash($clave, PASSWORD_DEFAULT);

            //Insertamos el usuario (el rol se pone a 0 por defecto)
            // El id no se indica porque es AUTO_INCREMENT: MySQL lo asigna solo
            $stmt = $conexion->prepare("INSERT INTO usuarios (usuario, clave) VALUES (:usuario, :password)");
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':password', $hash);   // se guarda el hash, no la contraseña
            $stmt->execute();

            $mensaje = "Usuario registrado correctamente";
        }

    } catch (PDOException $e) {
        // Si falla la base de datos, se muestra el error y se detiene la página
        die("Error con la base de datos: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Nexus Pulse</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>Nexus <span>Pulse</span></h1>
        <p class="intro">Crea tu cuenta para acceder a la búsqueda.</p>

        <!-- Aviso: con la clase "exito" sale en verde; sin ella, en rojo (error) -->
        <?php if ($mensaje != "") { ?>
            <div class="aviso <?php if (!$error) echo 'exito'; ?>"><?php echo $mensaje; ?></div>
        <?php } ?>

        <!-- Formulario de registro, se envía a esta misma página por POST -->
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <fieldset>
                <legend>Registro</legend>

                <!-- Si hubo error, se mantiene el nombre escrito para corregirlo.
                     maxlength="50" limita la longitud del nombre. -->
                <label class="campo" for="usuario">Usuario</label>
                <input value="<?php if ($error) echo htmlspecialchars($usuario); ?>"
                    id="usuario" name="usuario" type="text" maxlength="50" required>

                <label class="campo" for="clave">Clave</label>
                <input id="clave" name="clave" type="password" required>

                <button type="submit">Registrarse</button>
            </fieldset>
        </form>

        <!-- Enlace para volver al login -->
        <p class="intro">¿Ya tienes cuenta? <a href="loginPractica.php">Inicia sesión</a></p>
    </main>
</body>

</html>
