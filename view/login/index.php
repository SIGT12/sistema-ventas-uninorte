<?php
require_once("../../config/sesion.php");

// Si ya hay sesión válida, ir al dashboard
if (sesion_valida()) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}
// Primer acceso: mientras no exista ningún usuario activo se permite crear el primero
$primer_acceso = ((new Usuario())->contar_activos() === 0);
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Iniciar sesión | Sistema de Ventas</title>

    <link href="<?php echo BASE_URL; ?>/public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/public/lib/sweetalert2/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/bracket.css">
  </head>

  <body>
    <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

      <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal">[</span> Ventas <span class="tx-normal">]</span></div>
        <div class="tx-center mg-b-40">Sistema de Ventas<br>Inicio de Sesión</div>

        <form id="login_form" autocomplete="off">
          <div class="form-group">
            <input type="text" class="form-control" name="usu_sesion" id="usu_sesion" placeholder="Usuario (nombre de sesión)" required autofocus>
          </div>
          <div class="form-group">
            <div class="input-group">
              <input type="password" class="form-control" name="usu_clave" id="usu_clave" placeholder="Contraseña" required>
              <span class="input-group-btn">
                <button class="btn btn-secondary btn-ojo" type="button" tabindex="-1"><i class="fa fa-eye"></i></button>
              </span>
            </div>
          </div>
          <button type="submit" class="btn btn-info btn-block">Iniciar Sesión</button>
        </form>

        <?php if ($primer_acceso) { ?>
          <div class="mg-t-30 tx-center tx-12">
            No hay usuarios registrados.<br>
            <a href="#" id="btnPrimerUsuario" class="tx-info">Registrar primer usuario</a>
          </div>
        <?php } ?>
      </div>
    </div>

    <?php if ($primer_acceso) { ?>
    <!-- Modal: primer usuario (solo visible mientras la tabla no tenga usuarios activos) -->
    <div id="modalPrimero" class="modal fade" tabindex="-1" data-backdrop="static">
      <div class="modal-dialog" role="document">
        <div class="modal-content bd-0">
          <div class="modal-header pd-y-20 pd-x-25">
            <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Registrar primer usuario</h6>
          </div>
          <form id="primero_form" autocomplete="off">
            <div class="modal-body pd-25">
              <div class="form-group">
                <label class="form-control-label">Nombre: <span class="tx-danger">*</span></label>
                <input type="text" class="form-control" name="usu_nom" placeholder="Ingrese Nombre" required>
              </div>
              <div class="form-group">
                <label class="form-control-label">Usuario (Sesión): <span class="tx-danger">*</span></label>
                <input type="text" class="form-control" name="usu_sesion" placeholder="Ingrese Usuario" required>
              </div>
              <div class="form-group mg-b-0">
                <label class="form-control-label">Contraseña: <span class="tx-danger">*</span></label>
                <input type="password" class="form-control" name="usu_clave" placeholder="Ingrese Contraseña" required>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25" data-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <?php } ?>

    <script src="<?php echo BASE_URL; ?>/public/lib/jquery/jquery.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/popper.js/popper.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/bootstrap/bootstrap.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/sweetalert2/sweetalert2.all.min.js"></script>
    <script>var CTRL_LOGIN = "<?php echo BASE_URL; ?>/controller/login.php";</script>
    <script src="login.js"></script>
  </body>
</html>
