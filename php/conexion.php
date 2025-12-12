<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cafeteriautm3a";

// Creacion de la conexión a la BD
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}

?>