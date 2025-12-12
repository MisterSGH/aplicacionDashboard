<div class="modal fade" id="modalEditarCliente" tabindex="-1">
<div class="modal-dialog">
<form method="POST" action="php/sqlCrudClientes.php">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Editar Cliente</h5>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<input type="hidden" name="editIdcliente" id="editIdcliente">

<div class="form-group">
<label>Nombre</label>
<input type="text" name="editNombre" id="editNombre" class="form-control" required>
</div>

<div class="form-group">
<label>Usuario</label>
<input type="text" name="editUsuario" id="editUsuario" class="form-control" readonly>
</div>

<div class="form-group">
<label>¿Tiene Beca?</label>
<select name="editBeca" id="editBeca" class="form-control">
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>

<div class="form-group">
<label>Porcentaje de Beca</label>
<input type="number" name="editPorcentaje" id="editPorcentaje" class="form-control" min="0" max="100">
</div>

<input type="hidden" name="editarCliente">

</div>

<div class="modal-footer">
<button type="submit" class="btn btn-info">Actualizar</button>
<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
</div>

</div>
</form>
</div>
</div>
