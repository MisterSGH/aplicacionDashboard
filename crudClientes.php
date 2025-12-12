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

                    <h1 class="h3 mb-2 text-gray-800">Registros de Clientes</h1>

                    <div class="card shadow mb-4">

                        <div class="card-header py-3">
                            <button class="btn btn-success" data-toggle="modal" data-target="#modalCrearCliente">
                                <i class="fas fa-plus"></i> Nuevo Cliente
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">

                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Usuario</th>
                                            <th>Beca</th>
                                            <th>Porcentaje</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php
                                        $sql = "SELECT c.idcliente, c.nombre, u.usuario, c.beca, c.porcentaje, c.idusuario
FROM cliente c
JOIN usuario u ON c.idusuario = u.idusuario";

                                        $resultado = $conn->query($sql);

                                        while ($row = $resultado->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $row['idcliente'] ?></td>
                                                <td><?= $row['nombre'] ?></td>
                                                <td><?= $row['usuario'] ?></td>
                                                <td><?= $row['beca'] == 1 ? 'Sí' : 'No' ?></td>
                                                <td><?= $row['porcentaje'] ?>%</td>

                                                <td>
                                                    <button class="btn btn-info btn-sm"
                                                        data-toggle="modal" data-target="#modalEditarCliente"
                                                        onclick="editarCliente(
'<?= $row['idcliente'] ?>',
'<?= $row['nombre'] ?>',
'<?= $row['usuario'] ?>',
'<?= $row['beca'] ?>',
'<?= $row['porcentaje'] ?>',
'<?= $row['idusuario'] ?>'
)">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                </td>

                                                <td>
                                                    <button class="btn btn-danger btn-sm"
                                                        data-toggle="modal" data-target="#modalEliminarCliente"
                                                        onclick="borrarCliente(
'<?= $row['idcliente'] ?>',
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

                <?php include("modales/modalRegistrarCliente.php"); ?>
                <?php include("modales/modalEditarCliente.php"); ?>
                <?php include("modales/modalEliminarCliente.php"); ?>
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
        function editarCliente(idcliente, nombre, usuario, beca, porcentaje, idusuario) {
            document.getElementById('editIdcliente').value = idcliente;
            document.getElementById('editNombre').value = nombre;
            document.getElementById('editUsuario').value = usuario;
            document.getElementById('editBeca').value = beca;
            document.getElementById('editPorcentaje').value = porcentaje;
            document.getElementById('editIdusuario').value = idusuario;
        }

        function borrarCliente(idcliente, nombre) {
            document.getElementById('deleteIdcliente').value = idcliente;
            document.getElementById('nombreCliente').textContent = nombre;
        }
    </script>

</body>

</html>

<?php include("php/sqlCrudClientes.php"); ?>