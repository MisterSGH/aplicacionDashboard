<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
<!-- Sidebar - Brand -->
<a class="sidebar-brand d-flex align-items-center justify-content-center" href="menuPrincipalx.php">
<div class="sidebar-brand-icon rotate-n-15">
<i class="fas fa-laugh-wink"></i>
</div>
<div class="sidebar-brand-text mx-3"> Cafeteria UTM</div>
</a>
<!-- Divider -->
<hr class="sidebar-divider my-0">
<!-- Nav Item - Dashboard -->
<li class="nav-item active">
<a class="nav-link" href="menuPrincipalx.php">
<i class="fa-solid fa-bars"></i>
<span>Opciones de menu</span></a>
</li>
<!-- Divider -->
<hr class="sidebar-divider">
<!-- Heading -->
<div class="sidebar-heading">
Gestión
</div>
<!-- Nav Item - Pages Collapse Menu -->
<li class="nav-item">
<a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
aria-expanded="true" aria-controls="collapseTwo">
<i class="fa-solid fa-user-tie"></i>
<span>Usuarios</span>
</a>
<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
<h6 class="collapse-header">CRUD:</h6>
<a class="collapse-item" href="crudEmpleados.php">
<i class="fa-solid fa-user-gear"></i> Empleados
</a>
<a class="collapse-item" href="crudClientes.php">
<i class="fa-solid fa-users"></i> Clientes
</a>
</div>
</div>
</li>
<!-- Nav Item - Utilities Collapse Menu -->
<li class="nav-item">
<a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
aria-expanded="true" aria-controls="collapseUtilities">
<i class="fa-solid fa-burger"></i>
<span> Productos </span>
</a>
<div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
data-parent="#accordionSidebar">
<div class="bg-white py-2 collapse-inner rounded">
<h6 class="collapse-header">CRUD:</h6>
<a class="collapse-item" href="crudAlimentos.php"> <i class="fa-solid fa-utensils"> </i> Alimentos
</a>
<a class="collapse-item" href="crudBebidas.php"><i class="fa-solid fa-mug-hot"></i> Bebidas</a>
</div>
</div>
</li>
<!-- Divider -->
<hr class="sidebar-divider">
<!-- Heading -->
<div class="sidebar-heading">
Ventas
</div>
<!-- Nav Item - Pages Collapse Menu -->
<li class="nav-item">
<a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
aria-expanded="true" aria-controls="collapsePages">
<i class="fa-solid fa-money-bill-wave"></i>
<span>Operaciones</span>
</a>

<div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-
parent="#accordionSidebar">

<div class="bg-white py-2 collapse-inner rounded">
<h6 class="collapse-header">CRUD</h6>
<a class="collapse-item" href="cruVentas.php"><i class="fa-solid fa-hand-holding-dollar"></i>
Vender</a>
<a class="collapse-item" href="cruCambios.php"><i class="fa-solid fa-calendar-check"></i>
Modificar</a>
<a class="collapse-item" href="cruReportes.php"><i class="fa-solid fa-print"></i> Imprimir</a>
<div class="collapse-divider"></div>
</div>
</div>
</li>
<!-- Heading -->
<div class="sidebar-heading">
Cerrar Sesión
</div>
<!-- Nav Item - Pages Collapse Menu -->
<li class="nav-item">
<a class="nav-link collapsed" href="php/cerrarSesion.php"
aria-expanded="true" aria-controls="collapsePages">
<i class="fa-solid fa-right-from-bracket"></i>
<span>Salir</span>
</a>
</li>
<!-- Divider -->
<hr class="sidebar-divider d-none d-md-block">
<!-- Sidebar Toggler (Sidebar) -->
<div class="text-center d-none d-md-inline">
<button class="rounded-circle border-0" id="sidebarToggle"></button>
</div>
<!-- Sidebar Message -->
<div class="sidebar-card d-none d-lg-flex">
<img class="sidebar-card-illustration mb-2" src="images/utm.png" alt="...">
<p class="text-center mb-2"><strong>Cafe UTM</strong> </p>
<a class="btn btn-success btn-sm" href="">Ver más..</a>
</div>
</ul><?php ?>