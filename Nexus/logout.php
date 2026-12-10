<?php
/*
 * logout.php
 * ------------------------------------------------------------------
 * Cierra la sesión del usuario (botón "Cerrar sesión" del panel de
 * administración) y lo devuelve a la página de login.
 */

// Recuperamos la sesión actual para poder cerrarla
session_start();

// Borramos la sesión: se olvidan el usuario, su rol y su historial
session_destroy();

// Redirigimos al login
header("Location: loginPractica.php");

// exit detiene el script para que no se ejecute nada más después de la redirección
exit;
