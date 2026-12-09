<?php
$mensaje = "";
$error = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = $_POST['usuario'];
    $clave   = $_POST['clave'];

    try {
        //Conectamos con la bdd
        $conexion = new PDO("mysql:host=localhost;dbname=nexus;charset=utf8mb4", "jaime", "1234");

        //Comprobamos si ya existe ese usuario
        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $mensaje = "Ese usuario ya existe";
            $error = true;
        } else {
            //Ciframos la contraseña con hash
            $hash = password_hash($clave, PASSWORD_DEFAULT);

            //Insertamos el usuario (el rol se pone a 0 por defecto)
            $stmt = $conexion->prepare("INSERT INTO usuarios (usuario, clave) VALUES (:usuario, :clave)");
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':clave', $hash);
            $stmt->execute();

            $mensaje = "Usuario registrado correctamente";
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
    <title>Registro - Nexus Pulse</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>Nexus <span>Pulse</span></h1>
        <p class="intro">Crea tu cuenta para acceder a la búsqueda.</p>

        <?php if ($mensaje != "") { ?>
            <div class="aviso"><?php echo $mensaje; ?></div>
        <?php } ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <fieldset>
                <legend>Registro</legend>

                <label class="campo" for="usuario">Usuario</label>
                <input value="<?php if ($error) echo htmlspecialchars($usuario); ?>"
                    id="usuario" name="usuario" type="text" required>

                <label class="campo" for="clave">Clave</label>
                <input id="clave" name="clave" type="password" required>

                <button type="submit">Registrarse</button>
            </fieldset>
        </form>

        <p class="intro">¿Ya tienes cuenta? <a href="loginPractica.php">Inicia sesión</a></p>
    </main>
</body>

</html>