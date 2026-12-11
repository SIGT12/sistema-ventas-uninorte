<?php
require_once("../../config/sesion.php");
requerir_login();

$titulo = "Usuarios";
$activo = "usuarios";
require_once(VIEW_PATH . "layout/head.php");
require_once(VIEW_PATH . "layout/sidebar.php");
require_once(VIEW_PATH . "layout/header.php");
?>

    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="<?php echo BASE_URL; ?>/index.php">Mantenimiento</a>
          <span class="breadcrumb-item active">Usuarios</span>
        </nav>
      </div>

      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Usuarios</h4>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Mantenimiento de Usuarios</h6>

          <div class="d-flex justify-content-between align-items-center flex-wrap mg-b-15">
            <button id="btnNuevo" type="button" class="btn btn-primary"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>
            <div class="d-flex align-items-center mg-t-10 mg-sm-t-0">
              <label class="mg-b-0 mg-r-10 tx-bold">Buscar:</label>
              <input type="text" id="buscar" class="form-control wd-250" placeholder="Ingrese nombre o sesión...">
            </div>
          </div>

          <div class="table-wrapper">
            <table id="usuario_data" class="table display responsive nowrap">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nombre</th>
                  <th>Usuario (Sesión)</th>
                  <th>Fecha de creación</th>
                  <th>Fecha de modificación</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <!-- ########## END: MAIN PANEL ########## -->

    <?php require_once("modalmantenimiento.php"); ?>
    <?php require_once(VIEW_PATH . "layout/scripts.php"); ?>
    <script>var CTRL_USUARIO = "<?php echo BASE_URL; ?>/controller/usuario.php";</script>
    <script src="mntusuario.js"></script>
  </body>
</html>
