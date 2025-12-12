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

<h1 class="h3 mb-2 text-gray-800">Registros de Bebidas</h1>

<div class="card shadow mb-4">

<div class="card-header py-3">
<button class="btn btn-success" data-toggle="modal" data-target="#modalRegistrarBebidas">
<i class="fas fa-plus"></i> Nueva Bebida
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
<th>Tipo</th>
<th>Precio</th>
<th>Stock</th>
<th>modificar</th>
<th>borrar</th>
</tr>
</thead>

<tbody>
<?php
$sql = "SELECT * FROM bebida";
$resultado = $conn->query($sql);

while ($row = $resultado->fetch_assoc()) {
?>
<tr>
<td><?= $row['idbebida'] ?></td>
<td><?= $row['nombre'] ?></td>
<td><?= $row['descripcion'] ?></td>
<td><?= $row['tipo'] ?></td>
<td>$<?= $row['precio'] ?></td>
<td><?= $row['stock'] ?></td>

<td>
<button class="btn btn-info btn-sm"
data-toggle="modal" data-target="#modalEditarBebidas"
onclick="editarBebida(
'<?= $row['idbebida'] ?>',
'<?= $row['nombre'] ?>',
'<?= $row['descripcion'] ?>',
'<?= $row['tipo'] ?>',
'<?= $row['precio'] ?>',
'<?= $row['stock'] ?>'
)">
<i class="fa-solid fa-pen-to-square"></i>
</button>
</td>

<td>
<button class="btn btn-danger btn-sm"
data-toggle="modal" data-target="#modalEliminarBebidas"
onclick="borrarBebida(
'<?= $row['idbebida'] ?>',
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

<?php include("modales/modalRegistrarBebidas.php"); ?>
<?php include("modales/modalEditarBebidas.php"); ?>
<?php include("modales/modalEliminarBebidas.php"); ?>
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
function editarBebida(id, nombre, descripcion, tipo, precio, stock) {
    document.getElementById('editIdbebida').value = id;
    document.getElementById('editNombre').value = nombre;
    document.getElementById('editDescripcion').value = descripcion;
    document.getElementById('editTipo').value = tipo;
    document.getElementById('editPrecio').value = precio;
    document.getElementById('editStock').value = stock;
}

function borrarBebida(id, nombre) {
    document.getElementById('deleteIdbebida').value = id;
    document.getElementById('nombreBebida').textContent = nombre;
}
</script>

</body>
</html>

<?php include("php/sqlCrudBebidas.php"); ?>
