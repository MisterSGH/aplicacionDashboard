<div class="modal fade" id="modalEliminarCliente" tabindex="-1">
<div class="modal-dialog">
<form method="POST" action="php/sqlCrudClientes.php">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Eliminar Cliente</h5>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<input type="hidden" name="deleteIdcliente" id="deleteIdcliente">

<p class="text-center">
¿Deseas eliminar al cliente <b id="nombreCliente"></b>?
</p>

<input type="hidden" name="borrarCliente">

</div>

<div class="modal-footer">
<button type="submit" class="btn btn-danger">Eliminar</button>
<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
</div>

</div>
</form>
</div>
</div>
