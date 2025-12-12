<!-- Cargando el manejo de sesión -->
<?php
include("php/manejoSesion.php");
include("php/conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("php/encabezado.php"); ?>
</head>

<body id="page-top">
<div id="wrapper">

<?php include("php/menuLateral.php"); ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php include("php/barraSuperior.php"); ?>

<div class="container-fluid">

<h1 class="h3 mb-2 text-gray-800">Registros de Alimentos</h1>

<div class="card shadow mb-4">

<div class="card-header py-3">
<button class="btn btn-success" data-toggle="modal" data-target="#modalRegistrarAlimentos">
<i class="fas fa-plus"></i> Nuevo Alimento
</button>
</div>

<div class="card-body">
<div class="table-responsive">

<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
<thead>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Descripción</th>
<th>Precio</th>
<th>Stock</th>
<th>Modicicar</th>
<th>Borrar</th>
</tr>
</thead>

<tbody>
<?php
$sql = "SELECT * FROM alimentos";
$resultado = $conn->query($sql);

while ($row = $resultado->fetch_assoc()) {
?>
<tr>
<td><?= $row['idalimento'] ?></td>
<td><?= $row['nombre'] ?></td>
<td><?= $row['descripcion'] ?></td>
<td>$<?= $row['precio'] ?></td>
<td><?= $row['stock'] ?></td>

<td>
<button class="btn btn-info btn-sm"
data-toggle="modal" data-target="#modalEditarAlimentos"
onclick="editarAlimento(
'<?= $row['idalimento'] ?>',
'<?= $row['nombre'] ?>',
'<?= $row['descripcion'] ?>',
'<?= $row['precio'] ?>',
'<?= $row['stock'] ?>'
)">
<i class="fa-solid fa-pen-to-square"></i>
</button>
</td>

<td>
<button class="btn btn-danger btn-sm"
data-toggle="modal" data-target="#modalEliminarAlimentos"
onclick="borrarAlimento(
'<?= $row['idalimento'] ?>',
'<?= $row['nombre'] ?>'
)">
<i class="fa-solid fa-trash-can"></i>
</button>
</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>
</div>
</div>

<?php include("modales/modalRegistrarAlimentos.php"); ?>
<?php include("modales/modalEditarAlimentos.php"); ?>
<?php include("modales/modalEliminarAlimentos.php"); ?>
<?php include("php/piePagina.php"); ?>

</div>
</div>
</div>

<a class="scroll-to-top rounded" href="#page-top">
<i class="fas fa-angle-up"></i>
</a>

<?php include("php/logoutModal.php"); ?>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="js/demo/datatables-demo.js"></script>

<script>
function editarAlimento(id, nombre, descripcion, precio, stock) {
    document.getElementById('editIdalimento').value = id;
    document.getElementById('editNombre').value = nombre;
    document.getElementById('editDescripcion').value = descripcion;
    document.getElementById('editPrecio').value = precio;
    document.getElementById('editStock').value = stock;
}

function borrarAlimento(id, nombre) {
    document.getElementById('deleteIdalimento').value = id;
    document.getElementById('nombreAlimento').textContent = nombre;
}
</script>

</body>
</html>

<?php include("php/sqlCrudAlimentos.php"); ?>
