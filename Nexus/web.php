<?php
/*
 * web.php
 * ------------------------------------------------------------------
 * Página principal del buscador de partidas de Nexus Pulse.
 * Es la página a la que llegan los usuarios normales (rol 0) tras el login;
 * los administradores también pueden entrar desde el panel.
 * - Muestra el formulario de filtros, que se envía a buscar.php.
 * - Permite elegir cómo se ven los resultados (orden y mayúsculas/minúsculas);
 *   esas preferencias se guardan en cookies durante una semana.
 * - Muestra el historial de búsquedas de la sesión actual.
 * - Tiene botones para limpiar el historial y para cerrar sesión.
 */

session_start();

// Si no ha hecho login, fuera
if (!isset($_SESSION['usuario'])) {
    header("Location: loginPractica.php");
    exit;
}
// Guardamos el nombre del usuario en una variable corta para usarla después
$u = $_SESSION['usuario'];

// Cerrar sesión
// Se ejecuta al pulsar el botón "Cerrar sesión" (name="salir")
if (isset($_POST['salir'])) {
    session_destroy();
    header("Location: loginPractica.php");
    exit;
}

// Limpiar historial (no cierra la sesión)
// Se ejecuta al pulsar el botón "Limpiar historial" (name="limpiar")
if (isset($_POST['limpiar'])) {
    $_SESSION['historial'] = [];
}

// Preferencias de este usuario: si no hay cookie, valores por defecto
// Las cookies llevan el nombre del usuario para que cada uno tenga las suyas.
// ?? significa "si no existe, usa este valor".
$orden = $_COOKIE['orden_' . $u] ?? 'asc';
$formato = $_COOKIE['formato_' . $u] ?? 'minus';

// Historial ordenado y en mayúsculas/minúsculas según las preferencias
// El historial es un array: clave = texto de la búsqueda, valor = nº de resultados
$historial = $_SESSION['historial'];
if ($orden == 'asc') {
    // ksort ordena por la clave (el texto de la búsqueda) de la A a la Z
    ksort($historial, SORT_STRING | SORT_FLAG_CASE);
} else {
    // krsort ordena por la clave de la Z a la A
    krsort($historial, SORT_STRING | SORT_FLAG_CASE);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buscador Nexus Pulse</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<main>
    <h1>Nexus <span>Pulse</span></h1>
    <!-- Saludo con el nombre y el rol del usuario conectado -->
    <p class="intro">
        Hola <strong><?php echo htmlspecialchars($u); ?></strong>
        (<?php echo $_SESSION['rol'] == 1 ? "Administrador" : "Usuario"; ?>).
        Filtra el historial de partidas escribiendo en uno o varios campos. Puedes poner la palabra completa o solo una parte.
    </p>

    <!-- Solo los administradores ven el botón para volver al panel -->
    <?php if ($_SESSION['rol'] == 1) { ?>
        <p><a class="boton" href="admin.php">Volver al panel de administración</a></p>
    <?php } ?>

    <!-- Si en el login se encontró la cookie de la última búsqueda, se avisa -->
    <?php if (isset($_SESSION['ultima'])) { ?>
        <div class="aviso">Tu última búsqueda en una sesión anterior fue <?php echo htmlspecialchars($_SESSION['ultima']); ?></div>
    <?php } ?>

    <!-- El formulario envía los datos a buscar.php mediante el método POST -->
    <form action="./buscar.php" method="post">

        <fieldset>
            <legend>Filtros de búsqueda</legend>
            <p class="ayuda">Rellena un campo para buscar por una sola clave, o varios a la vez para combinarlos. Los campos vacíos no filtran. Al pulsar en un campo verás los valores disponibles.</p>

            <div class="cuadricula">
                <!-- Cada campo de texto tiene un <datalist> asociado (atributo list)
                     que sugiere los valores que existen al pulsar en él -->

                <!-- 1.ª clave del array: modo de juego -->
                <div>
                    <label class="campo" for="clave1">1.ª clave · Modo de juego</label>
                    <input type="text" id="clave1" name="clave1" list="lista-clave1" autocomplete="off" placeholder="Ej.: ranked, normal, aram">
                    <datalist id="lista-clave1">
                        <option value="ranked">
                        <option value="normal">
                        <option value="aram">
                    </datalist>
                </div>

                <!-- 2.ª clave del array: partida -->
                <div>
                    <label class="campo" for="clave2">2.ª clave · Partida</label>
                    <input type="text" id="clave2" name="clave2" list="lista-clave2" autocomplete="off" placeholder="Ej.: partida1 o partida2">
                    <datalist id="lista-clave2">
                        <option value="partida1">
                        <option value="partida2">
                    </datalist>
                </div>

                <!-- 3.ª clave del array: estadística -->
                <div>
                    <label class="campo" for="clave3">3.ª clave · Estadística</label>
                    <input type="text" id="clave3" name="clave3" list="lista-clave3" autocomplete="off" placeholder="Ej.: Bajas, daño,muertes">
                    <datalist id="lista-clave3">
                        <option value="Daño">
                        <option value="Bajas">
                        <option value="muertes">
                    </datalist>
                </div>

                <!-- Contenido del array: valor de la estadística -->
                <div>
                    <label class="campo" for="contenido">Contenido · Valor</label>
                    <input type="text" id="contenido" name="contenido" list="lista-contenido" autocomplete="off" placeholder="Ej.: 15000 o 150">
                    <datalist id="lista-contenido">
                        <option value="2">
                        <option value="3">
                        <option value="5">
                        <option value="7">
                        <option value="8">
                        <option value="9">
                        <option value="10">
                        <option value="13">
                        <option value="20">
                        <option value="25">
                        <option value="1000">
                        <option value="5000">
                        <option value="13000">
                        <option value="15000">
                        <option value="30000">
                    </datalist>
                </div>
            </div>
        </fieldset>

        <!-- Preferencias (se guardan en cookies 1 semana) -->
        <!-- "checked" marca la opción que el usuario eligió la última vez -->
        <fieldset>
            <legend>Presentación de los resultados</legend>
            <div class="opciones">
                <label><input type="radio" name="orden" value="asc" <?php if ($orden == 'asc') echo 'checked'; ?>> Ascendente</label>
                <label><input type="radio" name="orden" value="desc" <?php if ($orden == 'desc') echo 'checked'; ?>> Descendente</label>
            </div>
            <div class="opciones">
                <label><input type="radio" name="formato" value="mayus" <?php if ($formato == 'mayus') echo 'checked'; ?>> Mayúsculas</label>
                <label><input type="radio" name="formato" value="minus" <?php if ($formato == 'minus') echo 'checked'; ?>> Minúsculas</label>
            </div>
        </fieldset>

        <button type="submit">Buscar</button>
    </form>

    <!-- Historial de búsquedas de la sesión actual -->
    <h2>Últimas búsquedas</h2>
    <?php if (empty($historial)) { ?>
        <!-- empty() es verdadero si el historial no tiene ninguna búsqueda -->
        <p class="resumen">Todavía no has hecho ninguna búsqueda.</p>
    <?php } else { ?>
        <div class="tabla"><table>
            <tr><th>Búsqueda</th><th>Resultados</th></tr>
            <?php foreach ($historial as $busqueda => $num) {
                // Se muestra la búsqueda en mayúsculas o minúsculas según la preferencia
                // (mb_ para que también cambien letras como la ñ)
                if ($formato == 'mayus') {
                    $busqueda = mb_strtoupper($busqueda);
                } else {
                    $busqueda = mb_strtolower($busqueda);
                }
                echo "<tr><td>" . htmlspecialchars($busqueda) . "</td><td>" . $num . "</td></tr>";
            } ?>
        </table></div>
    <?php } ?>

    <!-- Botones para limpiar el historial o cerrar sesión (se procesan al principio de esta página) -->
    <form method="post">
        <button type="submit" name="limpiar">Limpiar historial</button>
        <button type="submit" name="salir">Cerrar sesión</button>
    </form>
</main>
</body>
</html>
