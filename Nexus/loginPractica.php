<?php
/*
 * loginPractica.php
 * ------------------------------------------------------------------
 * Página de inicio de sesión de Nexus Pulse.
 * 1. Muestra un formulario con usuario y clave.
 * 2. Al enviarlo, busca el usuario en la tabla "usuarios" de la base de datos.
 * 3. Comprueba la contraseña con password_verify (en la base de datos
 *    las contraseñas están cifradas, nunca en texto normal).
 * 4. Si es correcto, guarda los datos del usuario en la sesión y lo
 *    redirige según su rol:
 *       - rol 1 (administrador) -> admin.php (panel de administración)
 *       - rol 0 (usuario normal) -> web.php (buscador de partidas)
 * 5. Si no es correcto, muestra un aviso de error.
 */

// Inicia (o recupera) la sesión. La sesión permite que PHP "recuerde"
// quién ha iniciado sesión al pasar de una página a otra.
session_start();

// Incluimos la conexión con la base de datos (crea la variable $conexion)
require "conexion.php";

// Este bloque solo se ejecuta cuando se ha enviado el formulario (método POST).
// La primera vez que se abre la página no entra aquí y solo se ve el formulario.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recogemos lo que el usuario ha escrito en el formulario
    $usuario = $_POST['usuario'];
    $clave   = $_POST['clave'];

    try {
        //Buscamos el usuario por su identificador con una consulta preparada
        // Sentencia preparada: el valor se pone con un marcador (:usuario) en lugar
        // de escribirlo dentro del SQL. Así se evita la inyección SQL.
        $stmt = $conexion->prepare("SELECT id, usuario, clave, rol FROM usuarios WHERE usuario = :usuario");

        // Asociamos la variable $usuario al marcador :usuario
        $stmt->bindParam(':usuario', $usuario);

        // Ejecutamos la consulta
        $stmt->execute();

        // fetch() recoge la fila encontrada como un array asociativo:
        // $fila['id'], $fila['usuario'], $fila['clave'], $fila['rol'].
        // Si el usuario no existe, devuelve false.
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        //Primera parte del if: comprueba si existe ese usuario en la bdd
        //Segunda parte: comprueba que la contraseña escrita coincide con el hash guardado
        // password_verify compara la contraseña escrita con la cifrada de la base de datos
        if ($fila && password_verify($clave, $fila['clave'])) {

            // Login correcto: guardamos en la sesión los datos que usarán las demás páginas
            $_SESSION['id'] = $fila['id'];                 // id del usuario (sirve para que un admin no se borre a sí mismo)
            $_SESSION['usuario'] = $fila['usuario'];       // nombre del usuario
            $_SESSION['rol'] = (int) $fila['rol'];         // rol convertido a número entero (0 o 1)
            $_SESSION['historial'] = [];                   // historial de búsquedas vacío al empezar

            // Si hay cookie de la última búsqueda DE ESTE USUARIO, la guardo para mostrar el aviso
            // (la cookie la crea buscar.php y dura 24 horas)
            if (isset($_COOKIE['ultima_' . $usuario])) {
                $_SESSION['ultima'] = $_COOKIE['ultima_' . $usuario];
            }

            //Administradores al panel, el resto a la búsqueda
            if ($_SESSION['rol'] == 1) {
                header("Location: admin.php");
            } else {
                header("Location: web.php");
            }
            // Paramos el script después de redirigir
            exit;
        } else {
            // Usuario inexistente o contraseña incorrecta: activamos el aviso de error
            $err = true;
        }

    } catch (PDOException $e) {
        // Si falla la consulta, se muestra el error y se detiene la página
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
    <!-- Hoja de estilos común a toda la aplicación -->
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>Nexus <span>Pulse</span></h1>
        <p class="intro">Inicia sesión para acceder a la búsqueda.</p>

        <!-- Si el login ha fallado ($err existe), mostramos el aviso de error -->
        <?php if (isset($err)) { ?>
            <div class="aviso">Revise usuario y contraseña</div>
        <?php } ?>

        <!-- Formulario de login. Se envía a esta misma página ($_SERVER["PHP_SELF"]) por POST.
             htmlspecialchars evita que se pueda inyectar código HTML o JavaScript. -->
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <fieldset>
                <legend>Inicio de sesión</legend>

                <!-- Campo usuario. Si el login falla, se rellena con lo que se escribió
                     para que no haya que volver a teclearlo. -->
                <label class="campo" for="usuario">Usuario</label>
                <input value="<?php if (isset($usuario)) echo htmlspecialchars($usuario); ?>"
                    id="usuario" name="usuario" type="text" required>

                <!-- Campo clave: type="password" oculta lo que se escribe -->
                <label class="campo" for="clave">Clave</label>
                <input id="clave" name="clave" type="password" required>

                <button type="submit">Iniciar sesión</button>
            </fieldset>
        </form>

        <!-- Enlace a la página de registro para crear una cuenta nueva -->
        <p class="intro">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
    </main>
</body>

</html>
