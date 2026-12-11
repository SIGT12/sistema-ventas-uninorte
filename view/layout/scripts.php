    <script src="<?php echo BASE_URL; ?>/public/lib/jquery/jquery.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/popper.js/popper.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/bootstrap/bootstrap.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/moment/moment.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/jquery-ui/jquery-ui.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/jquery-switchbutton/jquery.switchButton.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/datatables/jquery.dataTables.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/datatables-responsive/dataTables.responsive.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/lib/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/js/bracket.js"></script>
    <script>
      // Si la sesión expira, cualquier petición AJAX redirige al login
      $(document).ajaxError(function (e, xhr) {
        if (xhr.status === 401) { window.location = "<?php echo BASE_URL; ?>/view/login/index.php"; }
      });
    </script>
