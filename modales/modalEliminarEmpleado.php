<div class="modal fade" id="BorrarFormulario" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="php/sqlCrudEmpleados.php" class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Eliminar empleado</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <p class="text-danger font-weight-bold">
                    ¿Está seguro que desea eliminar al empleado?
                </p>

                <p id="nombreEmpleado" class="h5 text-dark"></p>

                <!-- 👇 ESTOS name DEBEN COINCIDIR CON EL PHP -->
                <input type="hidden" name="deleteIdusuario" id="deleteIdusuario">
                <input type="hidden" name="deleteIdempleado" id="deleteIdempleado">
            </div>

            <div class="modal-footer">
                <!-- 👇 ESTE name ES CLAVE -->
                <button type="submit" name="btnEliminar" class="btn btn-danger">
                    Sí, eliminar
                </button>

                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Cancelar
                </button>
            </div>

        </form>
    </div>
</div>