<!-- Modal Registrar Bebida -->
<div class="modal fade" id="modalRegistrarBebidas" tabindex="-1" role="dialog" aria-labelledby="modalCrearBebidaLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="php/sqlCrudBebidas.php" method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Bebida</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Descripción:</label>
                    <textarea name="descripcion" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label>Tipo:</label>
                    <select name="tipo" class="form-control">
                        <option value="Fría">Fría</option>
                        <option value="Caliente">Caliente</option>
                        <option value="Otra">Otra</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Precio:</label>
                    <input type="text" name="precio" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Stock:</label>
                    <input type="number" name="stock" class="form-control" value="0">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="crear" class="btn btn-success">Registrar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </form>
    </div>
</div>
