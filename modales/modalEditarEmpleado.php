<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" action="php/sqlCrudEmpleados.php">

                <div class="modal-header">
                    <h5 class="modal-title">Editar Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <!-- IDS ocultos -->
                    <input type="hidden" id="editIdusuario" name="editIdusuario">
                    <input type="hidden" id="editIdempleado" name="editIdempleado">

                    <div class="mb-3">
                        <label>Nombre</label>
                        <input type="text" id="editNombre" name="editNombre" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Usuario</label>
                        <input type="text" id="editUsuario" name="editUsuario" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="text" id="editUPassword" name="editUPassword" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Turno</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="turno" id="turnoMat" value="Matutino">
                            <label for="turnoMat">Matutino</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="turno" id="turnoVesp" value="Vespertino">
                            <label for="turnoVesp">Vespertino</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" id="editEmail" name="editEmail" class="form-control">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" name="btnActualizar" class="btn btn-success">
                        Guardar cambios
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cerrar
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
