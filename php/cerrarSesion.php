<?php
//removiendo todas las variables de sesión
session_unset();
// destruyendo la sesion
session_destroy();
//redirigiendo al login
header("Location: ../login.php");