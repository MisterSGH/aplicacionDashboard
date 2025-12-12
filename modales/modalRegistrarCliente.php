<div class="modal fade" id="modalCrearCliente" tabindex="-1">
<div class="modal-dialog">
<form method="POST" action="php/sqlCrudClientes.php">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Registrar Nuevo Cliente</h5>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<div class="form-group">
<label>Nombre</label>
<input type="text" name="nombre" class="form-control" required>
</div>

<div class="form-group">
<label>Usuario</label>
<input type="text" name="usuario" class="form-control" required>
</div>

<div class="form-group">
<label>¿Tiene Beca?</label>
<select name="beca" class="form-control">
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>

<div class="form-group">
<label>Porcentaje de Beca</label>
<input type="number" name="porcentaje" class="form-control" min="0" max="100" value="0">
</div>

<input type="hidden" name="crearCliente">

</div>

<div class="modal-footer">
<button type="submit" class="btn btn-success">Guardar</button>
<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
</div>

</div>
</form>
</div>
</div>
