<?php
/*$usuarios = [
    'jairubre' => ['clave' => '0000', 'rol' => 1],
    'Alex'     => ['clave' => '1235', 'rol' => 0],
    'Ross'     => ['clave' => '1234', 'rol' => 1],
    'Pepe'     => ['clave' => '1236', 'rol' => 0],
    'juan'     => ['clave' => '1239', 'rol' => 1],
];*/

session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = $_POST['usuario'];
    $clave   = $_POST['clave'];

    try {
        //Conectamos con la bdd
        $conexion = new PDO("mysql:host=localhost;dbname=nexus;charset=utf8mb4", "jaime", "1234");

        //Buscamos el usuario por su nombre con una consulta preparada
        $stmt = $conexion->prepare("SELECT usuario, clave, rol FROM usuarios WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        //Primera parte del if: comprueba si existe ese usuario en la bdd
        //Segunda parte: comprueba que la contraseña escrita coincide con el hash guardado
        if ($fila && password_verify($clave, $fila['clave'])) {

            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['rol'] = $fila['rol'];
            $_SESSION['historial'] = [];

            // Si hay cookie de la última búsqueda DE ESTE USUARIO, la guardo para mostrar el aviso
            if (isset($_COOKIE['ultima_' . $usuario])) {
                $_SESSION['ultima'] = $_COOKIE['ultima_' . $usuario];
            }
            header("Location: web.php");
            exit;
        } else {
            $err = true;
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
    <title>Iniciar sesión - Nexus Pulse</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>Nexus <span>Pulse</span></h1>
        <p class="intro">Inicia sesión para acceder a la búsqueda.</p>

        <?php if (isset($err)) { ?>
            <div class="aviso">Revise usuario y contraseña</div>
        <?php } ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <fieldset>
                <legend>Inicio de sesión</legend>

                <label class="campo" for="usuario">Usuario</label>
                <input value="<?php if (isset($usuario)) echo htmlspecialchars($usuario); ?>"
                    id="usuario" name="usuario" type="text" required>

                <label class="campo" for="clave">Clave</label>
                <input id="clave" name="clave" type="password" required>

                <button type="submit">Iniciar sesión</button>
            </fieldset>
        </form>
    </main>
</body>

</html>