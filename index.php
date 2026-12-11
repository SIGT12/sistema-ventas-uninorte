<?php
require_once(__DIR__ . "/config/sesion.php");
requerir_login();

$stats = (new Producto())->get_estadisticas();
$pct_act = $stats["total"] > 0 ? round($stats["activos"] * 100 / $stats["total"]) : 0;
$pct_ina = $stats["total"] > 0 ? 100 - $pct_act : 0;

$titulo = "Dashboard";
$activo = "dashboard";
require_once(VIEW_PATH . "layout/head.php");
require_once(VIEW_PATH . "layout/sidebar.php");
require_once(VIEW_PATH . "layout/header.php");
?>

    <div class="br-mainpanel">
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="<?php echo BASE_URL; ?>/index.php">Inicio</a>
          <span class="breadcrumb-item active">Dashboard</span>
        </nav>
      </div>

      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Dashboard</h4>
        <p class="mg-b-0">Bienvenido, <strong><?php echo esc($_SESSION["usu_nom"]); ?></strong></p>
      </div>

      <div class="br-pagebody">
        <div class="row row-sm">
          <div class="col-sm-6 col-xl-4">
            <div class="bg-success rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-cube tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos Activos</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardActivos"><?php echo $stats["activos"]; ?></p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4 mg-t-20 mg-sm-t-0">
            <div class="bg-danger rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-cube tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos Inactivos</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardInactivos"><?php echo $stats["inactivos"]; ?></p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4 mg-t-20 mg-xl-t-0">
            <div class="bg-primary rounded overflow-hidden">
              <div class="pd-25 d-flex align-items-center">
                <i class="ion ion-stats-bars tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Total de Productos</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardTotal"><?php echo $stats["total"]; ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row row-sm mg-t-20">
          <div class="col-lg-7">
            <div class="card bd-0 shadow-base">
              <div class="card-header bg-transparent pd-20"><h6 class="card-title tx-uppercase tx-12 mg-b-0">Resumen de Productos</h6></div>
              <div class="card-body pd-20">
                <div style="max-width:320px;margin:auto"><canvas id="graficoProductos" height="220"></canvas></div>
                <p class="tx-center mg-t-15 mg-b-0 tx-13">
                  <span class="tx-success"><i class="fa fa-square"></i> Activos (<?php echo $stats["activos"]; ?>) <?php echo $pct_act; ?>%</span> &nbsp;
                  <span class="tx-danger"><i class="fa fa-square"></i> Inactivos (<?php echo $stats["inactivos"]; ?>) <?php echo $pct_ina; ?>%</span>
                </p>
              </div>
            </div>
          </div>
          <div class="col-lg-5 mg-t-20 mg-lg-t-0">
            <div class="card bd-0 shadow-base">
              <div class="card-header bg-transparent pd-20"><h6 class="card-title tx-uppercase tx-12 mg-b-0">Información del Sistema</h6></div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between"><span><i class="fa fa-user mg-r-10"></i> Usuario:</span> <strong><?php echo esc($_SESSION["usu_nom"]); ?></strong></li>
                <li class="list-group-item d-flex justify-content-between"><span><i class="fa fa-calendar mg-r-10"></i> Fecha:</span> <strong><?php echo date("d/m/Y"); ?></strong></li>
                <li class="list-group-item d-flex justify-content-between"><span><i class="fa fa-clock-o mg-r-10"></i> Hora:</span> <strong id="reloj"><?php echo date("H:i"); ?> hs</strong></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php require_once(VIEW_PATH . "layout/scripts.php"); ?>
    <script src="<?php echo BASE_URL; ?>/public/lib/chart.js/Chart.js"></script>
    <script>
      new Chart(document.getElementById("graficoProductos"), {
        type: "doughnut",
        data: {
          labels: ["Activos", "Inactivos"],
          datasets: [{ data: [<?php echo $stats["activos"]; ?>, <?php echo $stats["inactivos"]; ?>],
                       backgroundColor: ["#23BF08", "#DC3545"] }]
        },
        options: { legend: { display: false }, cutoutPercentage: 65 }
      });
      setInterval(function () {
        var d = new Date();
        $("#reloj").text(("0"+d.getHours()).slice(-2) + ":" + ("0"+d.getMinutes()).slice(-2) + " hs");
      }, 30000);
    </script>
  </body>
</html>
