<?php
include "connection.php";

// Siguranță: Doar angajații (adminii) au dreptul să șteargă înregistrări
if(!isset($_SESSION['user'])) { 
    header("Location: login.php"); 
    exit(); 
}

// Logica ta: selectăm mai întâi rândul ca să știm ce fișier imagine trebuie șters de pe server
$sql1="SELECT * FROM images WHERE id='{$_GET['id']}'";
$query=mysqli_query($con, $sql1) or die(mysqli_error($con));
$row=mysqli_fetch_array($query);

// Ștergem fișierul de pe disc folosind funcția ta originală
if(file_exists($row["image"])) {
    unlink($row["image"]);
}

// Ștergem definitiv înregistrarea din baza de date
$sql2="DELETE FROM images WHERE id='{$_GET['id']}'";
$query=mysqli_query($con, $sql2) or die(mysqli_error($con));

// Redirecționăm înapoi pe pagina principală
header('location:index.php');
exit();
?>