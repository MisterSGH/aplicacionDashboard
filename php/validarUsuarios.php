<?php
session_start(); //inicia una nueva sesión o reanuda la existente
include("conexion.php"); //el metodo include() incluye y evalua el archivo

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $passwordLogin = $_POST["passwordLogin"];

  echo "Los datos que se recibieron fueron: <br>";
  echo "Usuario: $username<br>";
  echo "Su contraseña es: $passwordLogin<br>";

  $sql = "SELECT * from usuario where usuario='$username' AND password='$passwordLogin'";
  echo $sql;
  $result = $conn->query($sql);
  echo "Numero de filas: " . $result->num_rows . "<br>";

  if ($result->num_rows > 0) {
    $_SESSION['usuario'] = $username;
    $_SESSION['idusuario'] = $result->fetch_assoc()['idusuario'];

    header("Location: ../crudEmpleados.php"); //una vez validado, redirige al menu principal al usuario

  } else {
    header("Location: ../login.php?error=1"); //si no se valida, regresa al login
    echo "Usuario o contraseña incorrectos";
  }
  // 

}
