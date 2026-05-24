<?php
include 'connection.php';

// Nu mai apelăm session_start() manual pentru că a fost deja pornită în connection.php
// Golim toate variabilele din sesiune
$_SESSION = array();

// Distrugem sesiunea complet
session_destroy();

// Ștergem cookie-ul de "Remember Me" setându-i valabilitatea în trecut
setcookie('remember_me', '', time() - 3600, "/");

// Redirecționăm curat înapoi la pagina principală
header("Location: index.php");
exit();
?>