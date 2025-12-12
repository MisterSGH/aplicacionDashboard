  <!-- Modal Registrar Empleado -->
  <div class="modal fade" id="modalCrear" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
          <form method="post" action="php/sqlCrudEmpleados.php" class="modal-content">

              <div class="modal-header">
                  <h5 class="modal-title">Nuevo empleado</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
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
                      <label>Password</label>
                      <input type="password" name="password" class="form-control" required>

                  </div>
                  <div class="form-group">
                      <label>Turno</label><br>
                      <label><input type="radio" name="turno" value="Matutino" checked> Matutino</label>
                      <label class="ml-3"><input type="radio" name="turno" value="Vespertino"> Vespertino</label>
                  </div>
                  <div class="form-group">
                      <label>Rol</label>
                      <select name="rol" id="rol" class="form-select">
                          <option value="Administrador">Administrador</option>
                          <option value="Empleado">Empleado</option>
                      </select>
                  </div>
                  <div class="form-group">
                      <label>Email</label>
                      <input type="email" name="email" class="form-control">
                  </div>
              </div>
              <div class="modal-footer">
                  <button type="submit" name="crear" class="btn btn-success">Crear</button>
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              </div>
          </form>
      </div>
  </div>
  <!--fin modal crear-->