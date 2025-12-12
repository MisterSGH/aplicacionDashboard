<?php
include("conexion.php");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -------------------------------------------------
    // ✅ CREAR NUEVO REGISTRO
    // -------------------------------------------------
    if (isset($_POST['crear'])) {

        $nombre   = trim($_POST['nombre'] ?? '');
        $usuario  = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';
        $email    = trim($_POST['email'] ?? '');
        $rol      = $_POST['rol'] ?? 'Empleado';
        $turno    = $_POST['turno'] ?? 'Matutino';

        if ($nombre === '' || $usuario === '' || $password === '') {
            echo "<script>
                alert('Nombre, usuario y password son obligatorios');
                window.location.href = '../crudEmpleados.php';
            </script>";
            exit;
        }

        // Verificar si el usuario ya existe
        $sql = "SELECT * FROM usuario WHERE usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            echo "<script>
                alert('El usuario ya existe');
                window.location.href = '../crudEmpleados.php';
            </script>";
            exit;
        }

        // Insertar usuario
        $stmt = $conn->prepare(
            "INSERT INTO usuario (usuario, password, email, rol) 
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $usuario, $password, $email, $rol);

        if ($stmt->execute()) {
            $idusuario = $stmt->insert_id;

            // Insertar empleado
            $stmt2 = $conn->prepare(
                "INSERT INTO empleado (idusuario, nombre, turno) 
                 VALUES (?, ?, ?)"
            );
            $stmt2->bind_param("iss", $idusuario, $nombre, $turno);
            $stmt2->execute();
            $stmt2->close();

            echo "<script>
                alert('Registro creado correctamente');
                window.location.href = '../crudEmpleados.php';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Error al crear el usuario');
                window.location.href = '../crudEmpleados.php';
            </script>";
            exit;
        }
    }


    // -------------------------------------------------
    // ✅ ACTUALIZAR REGISTRO
    // -------------------------------------------------
    if (isset($_POST['btnActualizar'])) {

        $idusuario  = $_POST['editIdusuario'];
        $usuario    = $_POST['editUsuario'];
        $password   = $_POST['editUPassword'];
        $email      = $_POST['editEmail'];

        $idempleado = $_POST['editIdempleado'];
        $nombre     = $_POST['editNombre'];
        $turno      = $_POST['turno'];

        // Actualizar usuario
        $stmt = $conn->prepare(
            "UPDATE usuario 
             SET usuario = ?, password = ?, email = ?
             WHERE idusuario = ?"
        );
        $stmt->bind_param("sssi", $usuario, $password, $email, $idusuario);
        $stmt->execute();
        $stmt->close();

        // Actualizar empleado
        $stmt2 = $conn->prepare(
            "UPDATE empleado 
             SET nombre = ?, turno = ?
             WHERE idempleado = ?"
        );
        $stmt2->bind_param("ssi", $nombre, $turno, $idempleado);
        $stmt2->execute();
        $stmt2->close();

        echo "<script>
            alert('Registro actualizado correctamente');
            window.location.href = '../crudEmpleados.php';
        </script>";
        exit;
    }


    // -------------------------------------------------
    // ✅ ELIMINAR REGISTRO
    // -------------------------------------------------
    if (isset($_POST['btnEliminar'])) {

        $idusuario  = $_POST['deleteIdusuario'];
        $idempleado = $_POST['deleteIdempleado'];

        // Eliminar primero el empleado (por la llave foránea)
        $stmt = $conn->prepare(
            "DELETE FROM empleado WHERE idempleado = ?"
        );
        $stmt->bind_param("i", $idempleado);
        $stmt->execute();
        $stmt->close();

        // Luego eliminar el usuario
        $stmt2 = $conn->prepare(
            "DELETE FROM usuario WHERE idusuario = ?"
        );
        $stmt2->bind_param("i", $idusuario);
        $stmt2->execute();
        $stmt2->close();

        echo "<script>
            alert('Registro eliminado correctamente');
            window.location.href = '../crudEmpleados.php';
        </script>";
        exit;
    }
}
