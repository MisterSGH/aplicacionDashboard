<?php
include(__DIR__ . "/conexion.php"); // Ruta segura

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -------------------------------------------------
    // CREAR NUEVA BEBIDA
    // -------------------------------------------------
    if (isset($_POST['crear'])) {
        $nombre      = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $tipo        = $_POST['tipo'] ?? 'Fría';
        $precio      = trim($_POST['precio'] ?? '');
        $stock       = intval($_POST['stock'] ?? 0);

        if ($nombre === '' || $precio === '') {
            echo "<script>alert('Nombre y precio son obligatorios'); window.location.href='../crudBebidas.php';</script>";
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO bebida (nombre, descripcion, tipo, precio, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $nombre, $descripcion, $tipo, $precio, $stock);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Bebida creada correctamente'); window.location.href='../crudBebidas.php';</script>";
        exit;
    }

    // -------------------------------------------------
    // ACTUALIZAR BEBIDA
    // -------------------------------------------------
    if (isset($_POST['btnActualizar'])) {
        $idbebida    = $_POST['editIdbebida'];
        $nombre      = trim($_POST['editNombre'] ?? '');
        $descripcion = trim($_POST['editDescripcion'] ?? '');
        $tipo        = $_POST['editTipo'] ?? 'Fría';
        $precio      = trim($_POST['editPrecio'] ?? '');
        $stock       = intval($_POST['editStock'] ?? 0);

        $stmt = $conn->prepare("UPDATE bebida SET nombre=?, descripcion=?, tipo=?, precio=?, stock=? WHERE idbebida=?");
        $stmt->bind_param("ssssii", $nombre, $descripcion, $tipo, $precio, $stock, $idbebida);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Bebida actualizada correctamente'); window.location.href='../crudBebidas.php';</script>";
        exit;
    }

    // -------------------------------------------------
    // ELIMINAR BEBIDA
    // -------------------------------------------------
    if (isset($_POST['btnEliminar'])) {
        $idbebida = $_POST['deleteIdbebida'];

        $stmt = $conn->prepare("DELETE FROM bebida WHERE idbebida=?");
        $stmt->bind_param("i", $idbebida);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Bebida eliminada correctamente'); window.location.href='../crudBebidas.php';</script>";
        exit;
    }
}
