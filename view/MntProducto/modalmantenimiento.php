<div id="modalmantenimiento" class="modal fade" tabindex="-1" data-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content bd-0">

      <div class="modal-header pd-y-20 pd-x-25">
        <h6 id="mdltitulo" class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Nuevo Registro</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
      </div>

      <form method="post" id="producto_form" autocomplete="off">
        <div class="modal-body pd-25">
          <input type="hidden" id="prod_id" name="prod_id">
          <div class="form-group mg-b-0">
            <label class="form-control-label">Nombre del Producto: <span class="tx-danger">*</span></label>
            <input type="text" class="form-control" id="prod_nom" name="prod_nom" maxlength="150" placeholder="Ingrese Nombre del Producto" required>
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
