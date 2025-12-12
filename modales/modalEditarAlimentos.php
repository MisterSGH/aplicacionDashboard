<!-- Modal Editar Alimento -->
<div class="modal fade" id="modalEditarAlimentos" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="php/sqlCrudAlimentos.php" method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Alimento</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="editIdalimento" id="editIdalimento">
                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" name="editNombre" id="editNombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Descripción:</label>
                    <textarea name="editDescripcion" id="editDescripcion" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label>Precio:</label>
                    <input type="text" name="editPrecio" id="editPrecio" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Stock:</label>
                    <input type="number" name="editStock" id="editStock" class="form-control" value="0">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="btnActualizar" class="btn btn-primary">Actualizar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </form>
    </div>
</div>
