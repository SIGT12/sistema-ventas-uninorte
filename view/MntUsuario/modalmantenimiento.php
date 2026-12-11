<div id="modalmantenimiento" class="modal fade" tabindex="-1" data-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content bd-0">

      <div class="modal-header pd-y-20 pd-x-25">
        <h6 id="mdltitulo" class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Nuevo Registro</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
      </div>

      <form method="POST" id="usuario_form" autocomplete="off">
        <div class="modal-body pd-25">
          <input type="hidden" name="usu_id" id="usu_id">

          <div class="form-group">
            <label class="form-control-label">Nombre: <span class="tx-danger">*</span></label>
            <input type="text" class="form-control" id="usu_nom" name="usu_nom" maxlength="150" placeholder="Ingrese Nombre" required>
          </div>

          <div class="form-group">
            <label class="form-control-label">Usuario (Sesión): <span class="tx-danger">*</span></label>
            <input type="text" class="form-control" id="usu_sesion" name="usu_sesion" maxlength="150" placeholder="Ingrese Usuario" required>
          </div>

          <div class="form-group mg-b-0">
            <label class="form-control-label" id="lblClave">Contraseña: <span class="tx-danger">*</span></label>
            <div class="input-group">
              <input type="password" class="form-control" id="usu_clave" name="usu_clave" placeholder="Ingrese Contraseña" autocomplete="new-password">
              <span class="input-group-btn">
                <button class="btn btn-secondary btn-ojo" type="button" tabindex="-1"><i class="fa fa-eye"></i></button>
              </span>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal">Cerrar</button>
          <button type="submit" id="btnGuardar" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">Guardar</button>
        </div>
      </form>

    </div>
  </div>
</div>
