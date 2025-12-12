<?php
include(__DIR__ . "/conexion.php"); // Ruta segura

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -------------------------------------------------
    // CREAR ALIMENTO
    // -------------------------------------------------
    if (isset($_POST['crear'])) {
        $nombre      = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $precio      = trim($_POST['precio'] ?? '');
        $stock       = intval($_POST['stock'] ?? 0);

        if ($nombre === '' || $precio === '') {
            echo "<script>alert('Nombre y precio son obligatorios'); window.location.href='../crudAlimentos.php';</script>";
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO alimentos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $nombre, $descripcion, $precio, $stock);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Alimento creado correctamente'); window.location.href='../crudAlimentos.php';</script>";
        exit;
    }

    // -------------------------------------------------
    // ACTUALIZAR ALIMENTO
    // -------------------------------------------------
    if (isset($_POST['btnActualizar'])) {
        $idalimento  = $_POST['editIdalimento'];
        $nombre      = trim($_POST['editNombre'] ?? '');
        $descripcion = trim($_POST['editDescripcion'] ?? '');
        $precio      = trim($_POST['editPrecio'] ?? '');
        $stock       = intval($_POST['editStock'] ?? 0);

        $stmt = $conn->prepare("UPDATE alimentos SET nombre=?, descripcion=?, precio=?, stock=? WHERE idalimento=?");
        $stmt->bind_param("sssii", $nombre, $descripcion, $precio, $stock, $idalimento);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Alimento actualizado correctamente'); window.location.href='../crudAlimentos.php';</script>";
        exit;
    }

    // -------------------------------------------------
    // ELIMINAR ALIMENTO
    // -------------------------------------------------
    if (isset($_POST['btnEliminar'])) {
        $idalimento = $_POST['deleteIdalimento'];

        $stmt = $conn->prepare("DELETE FROM alimentos WHERE idalimento=?");
        $stmt->bind_param("i", $idalimento);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Alimento eliminado correctamente'); window.location.href='../crudAlimentos.php';</script>";
        exit;
    }
}
