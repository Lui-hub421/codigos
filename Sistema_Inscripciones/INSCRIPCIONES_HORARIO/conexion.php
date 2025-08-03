<?php
$host = "localhost";
$puerto = 3307;
$user = "root"; 
$pass = ""; 
$db = "sistema_inscripciones";

$conn = new mysqli($host, $user, $pass, $db, $puerto);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
