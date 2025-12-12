<?php
include("conexion.php");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -------------------------------------------------
    // ✅ CREAR NUEVO CLIENTE
    // -------------------------------------------------
    if (isset($_POST['crearCliente'])) {

        $nombre     = trim($_POST['nombre'] ?? '');
        $usuario    = trim($_POST['usuario'] ?? '');
        $beca       = $_POST['beca'] ?? 0;
        $porcentaje = $_POST['porcentaje'] ?? 0;

        if ($nombre === '' || $usuario === '') {
            echo "<script>
                alert('Nombre y usuario son obligatorios');
                window.location.href = '../crudClientes.php';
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
                window.location.href = '../crudClientes.php';
            </script>";
            exit;
        }

        // Insertar usuario (solo usuario, porque clientes no usan password aquí)
        $stmt = $conn->prepare(
            "INSERT INTO usuario (usuario, rol) 
             VALUES (?, 'Cliente')"
        );
        $stmt->bind_param("s", $usuario);

        if ($stmt->execute()) {
            $idusuario = $stmt->insert_id;

            // Insertar cliente
            $stmt2 = $conn->prepare(
                "INSERT INTO cliente (idusuario, nombre, beca, porcentaje) 
                 VALUES (?, ?, ?, ?)"
            );
            $stmt2->bind_param("isii", $idusuario, $nombre, $beca, $porcentaje);
            $stmt2->execute();
            $stmt2->close();

            echo "<script>
                alert('Cliente registrado correctamente');
                window.location.href = '../crudClientes.php';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Error al crear el cliente');
                window.location.href = '../crudClientes.php';
            </script>";
            exit;
        }
    }


    // -------------------------------------------------
    // ✅ ACTUALIZAR CLIENTE
    // -------------------------------------------------
    if (isset($_POST['editarCliente'])) {

        $idcliente  = $_POST['editIdcliente'];
        $nombre     = $_POST['editNombre'];
        $beca       = $_POST['editBeca'];
        $porcentaje = $_POST['editPorcentaje'];

        // Actualizar cliente
        $stmt = $conn->prepare(
            "UPDATE cliente 
             SET nombre = ?, beca = ?, porcentaje = ?
             WHERE idcliente = ?"
        );
        $stmt->bind_param("siii", $nombre, $beca, $porcentaje, $idcliente);
        $stmt->execute();
        $stmt->close();

        echo "<script>
            alert('Cliente actualizado correctamente');
            window.location.href = '../crudClientes.php';
        </script>";
        exit;
    }


    // -------------------------------------------------
    // ✅ ELIMINAR CLIENTE
    // -------------------------------------------------
    if (isset($_POST['borrarCliente'])) {

        $idcliente = $_POST['deleteIdcliente'];

        // Obtener idusuario del cliente
        $stmt = $conn->prepare(
            "SELECT idusuario FROM cliente WHERE idcliente = ?"
        );
        $stmt->bind_param("i", $idcliente);
        $stmt->execute();
        $res = $stmt->get_result();
        $fila = $res->fetch_assoc();
        $idusuario = $fila['idusuario'];
        $stmt->close();

        // Eliminar cliente
        $stmt2 = $conn->prepare(
            "DELETE FROM cliente WHERE idcliente = ?"
        );
        $stmt2->bind_param("i", $idcliente);
        $stmt2->execute();
        $stmt2->close();

        // Eliminar usuario
        $stmt3 = $conn->prepare(
            "DELETE FROM usuario WHERE idusuario = ?"
        );
        $stmt3->bind_param("i", $idusuario);
        $stmt3->execute();
        $stmt3->close();

        echo "<script>
            alert('Cliente eliminado correctamente');
            window.location.href = '../crudClientes.php';
        </script>";
        exit;
    }
}
