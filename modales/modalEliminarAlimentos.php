<!-- Modal Eliminar Alimento -->
<div class="modal fade" id="modalEliminarAlimentos" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="php/sqlCrudAlimentos.php" method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Eliminar Alimento</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>¿Deseas eliminar el alimento <strong id="nombreAlimento"></strong>?</p>
                <input type="hidden" name="deleteIdalimento" id="deleteIdalimento">
            </div>
            <div class="modal-footer">
                <button type="submit" name="btnEliminar" class="btn btn-danger">Eliminar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            </div>
        </form>
    </div>
</div>
