<?php
include("validarUsuarios.php");
//session_start(); //metodo que inicia la sesión
// Si ya hay sesión, obtener los datos del usuario
if (isset($_SESSION['usuario'])) {
$username = $_SESSION['usuario'];
$rol_usuario = "bienvenido"; // Aquí podrías obtener el rol desde la base de datos si es necesario
$id_usuario = $_SESSION['idusuario'];
} else { // Si no hay sesión, redirigir al login
header("Location: login.php");
exit;
}