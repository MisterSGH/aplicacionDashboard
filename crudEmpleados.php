<!-- Cargando el manejo de sesión -->
<?php
include("php/manejoSesion.php"); //manejo de la sesión
//manejo de sesion para evitar que un usuario
//entre sin haberse autenticado 
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <!--Trayendo el archivo del encabezado-->
    <?php include("php/encabezado.php"); ?>
</head>

<body id="page-top">
    <!-- Page Wrapper/ div principal -->
    <div id="wrapper">
        <!-- Sidebar / Menu lateral -->
        <?php include("php/menuLateral.php"); ?>
        <!-- End of Sidebar / fin del Menu lateral -->
        <!-- Content Wrapper / div del contenido de la pagina -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar / barra superior -->
                <?php include("php/barraSuperior.php"); ?>
                <!-- End of Topbar -->
                <!-- Begin Page Content /fichas centrales -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Panel de información</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generar Reporte</a>
                    </div>
                    <!-- Content Row -->
                    <div class="row">
                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Número de empleados (Monthly)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">12</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Ganancias (Mensuales)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">$215,000</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1"> % Ventas del dia
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">50%</div>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: 50%" aria-valuenow="50" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Pending Requests Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Comandas Pendientes</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">18</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid">

                            <!-- Page Heading -->
                            <h1 class="h3 mb-2 text-gray-800">Registros de Empleados</h1>
                            <p class="mb-4"></p>

                            <!-- DataTales Example -->


                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <div class="mb-3">

                                        <!-- Botón para abrir modal crear -->
                                        <button class="btn btn-success" data-toggle="modal" data-target="#modalCrear">
                                            <i class="fas fa-plus"></i> Nuevo empleado
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>Nombre</th>
                                                    <th>Usuario</th>
                                                    <th>Password</th>
                                                    <th>Turno </th>
                                                    <th>E-mail</th>
                                                    <th>Rol</th>
                                                    <th> </th>
                                                    <th> </th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>Nombre</th>
                                                    <th>Usuario</th>
                                                    <th>Password</th>
                                                    <th>Turno </th>
                                                    <th>E-mail</th>
                                                    <th>Rol</th>
                                                    <th> </th>
                                                    <th> </th>

                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <!--incluyendo el codigo de mysql y php para mostrar los datos-->
                                                <?php
                                                include("php/conexion.php");
                                                $sql = "SELECT e.idempleado, e.nombre,u.idusuario, u.usuario, u.password, e.turno, u.email, u.rol
                                                FROM empleado e
                                                JOIN usuario u ON e.idusuario = u.idusuario";
                                                $resultado = $conn->query($sql);
                                                if ($resultado->num_rows > 0) {
                                                    //output data of each row
                                                    while ($row = $resultado->fetch_assoc()) {
                                                ?>
                                                        <tr>
                                                            <td><?php echo $row["idempleado"] ?></td>
                                                            <td><?php echo $row["nombre"] ?></td>
                                                            <td><?php echo $row["usuario"] ?></td>
                                                            <td><?php echo $row["password"] ?></td>
                                                            <td><?php echo $row["turno"] ?></td>
                                                            <td><?php echo $row["email"] ?></td>
                                                            <td><?php echo $row["rol"] ?></td>
                                                            <th>
                                                                <button type="button" class="btn btn-info btn-sm"
                                                                    data-toggle="modal" data-target="#modalEditar"
                                                                    onclick="editarRegistro(
                                                            '<?= $row['idusuario'] ?>',
                                                            '<?= $row['usuario'] ?>',
                                                            '<?= $row['password'] ?>',
                                                            '<?= $row['email'] ?>',
                                                            '<?= $row['idempleado'] ?>',
                                                            '<?= $row['nombre'] ?>',
                                                            '<?= $row['turno'] ?>'
                                                            )">
                                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                                </button>

                                                            </th>
                                                            <th>
                                                                <button
                                                                    type="button"
                                                                    class="btn btn-danger btn-sm"
                                                                    data-toggle="modal"
                                                                    data-target="#BorrarFormulario"
                                                                    onclick="borraRegistro(
                                                                    '<?= $row['idusuario'] ?>',
                                                                    '<?= $row['idempleado'] ?>',
                                                                    '<?= $row['nombre'] ?>'
                                                                )">

                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            </th>

                                                        </tr>
                                                <?php
                                                    } //cierre del while
                                                } else {
                                                    echo "0 results";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Modal Crear Usuario-->
                        <?php include("modales/modalRegistrarEmpleado.php"); ?>
                        <!-- Modal Editar Usuario-->
                        <?php include("modales/modalEditarEmpleado.php"); ?>
                        <!-- Modal Borrar Usuario-->
                        <?php include("modales/modalEliminarEmpleado.php"); ?>


                        <!-- Content Row -->
                        <div class="row">
                        </div>
                        <!-- Content Row -->
                        <div class="row">


                        </div>
                    </div>
                    <!-- /.container-fluid -->
                </div>
                <!-- End of Main Content -->
                <!-- Footer -->
                <?php include("php/piePagina.php"); ?>
                <!-- End of Footer -->
            </div>
            <!-- End of Content Wrapper -->
        </div>
        <!-- End of Page Wrapper -->
        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>
        <!-- Logout Modal-->
        <?php include("php/logoutModal.php"); ?>
        <!--Logout Modal-->
        <!-- Bootstrap core JavaScript-->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- Core plugin JavaScript-->
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
        <!-- Custom scripts for all pages-->
        <script src="js/sb-admin-2.min.js"></script>
        <!-- Page level plugins -->
        
        <!-- Page level custom scripts -->
        

        <!-- Page level plugins -->
        <script src="vendor/datatables/jquery.dataTables.min.js"></script>
        <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

        <!-- Page level custom scripts -->
        <script src="js/demo/datatables-demo.js"></script>

        <script>
            function editarRegistro(idusuario, usuario, password, email, idempleado, nombre, turno) {
                document.getElementById('editIdusuario').value = idusuario;
                document.getElementById('editUsuario').value = usuario;
                document.getElementById('editUPassword').value = password;
                document.getElementById('editEmail').value = email;
                document.getElementById('editIdempleado').value = idempleado;
                document.getElementById('editNombre').value = nombre;

                // Seleccionar radio button del turno
                const radio = document.querySelector(`input[name="turno"][value="${turno}"]`);
                if (radio) radio.checked = true;

                // Mostrar modal
                let modal = new bootstrap.Modal(document.getElementById('modalEditar'));
                modal.show();
            }

            function borraRegistro(idusuario, idempleado, nombre) {
                document.getElementById('deleteIdusuario').value = idusuario;
                document.getElementById('deleteIdempleado').value = idempleado;
                document.getElementById('nombreEmpleado').textContent = nombre;
            }
        </script>

</body>

</html>
<?php include("php/sqlCrudEmpleados.php"); ?>