<!-- Modal Editar Bebida -->
<div class="modal fade" id="modalEditarBebidas" tabindex="-1" role="dialog" aria-labelledby="modalEditarBebidaLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="php/sqlCrudBebidas.php" method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Bebida</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editIdbebida" name="editIdbebida">
                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" id="editNombre" name="editNombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Descripción:</label>
                    <textarea id="editDescripcion" name="editDescripcion" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label>Tipo:</label>
                    <select id="editTipo" name="editTipo" class="form-control">
                        <option value="Fría">Fría</option>
                        <option value="Caliente">Caliente</option>
                        <option value="Otra">Otra</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Precio:</label>
                    <input type="text" id="editPrecio" name="editPrecio" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Stock:</label>
                    <input type="number" id="editStock" name="editStock" class="form-control" value="0">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="btnActualizar" class="btn btn-primary">Actualizar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </form>
    </div>
</div>
