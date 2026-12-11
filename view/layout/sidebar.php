<?php $activo = $activo ?? ''; $mant = in_array($activo, ['productos', 'usuarios']); ?>
    <!-- ########## START: LEFT PANEL ########## -->
    <div class="br-logo"><a href="<?php echo BASE_URL; ?>/index.php"><span>[</span>Ventas<span>]</span></a></div>
    <div class="br-sideleft overflow-y-auto">
      <label class="sidebar-label pd-x-15 mg-t-20">Navegación</label>
      <div class="br-sideleft-menu">

        <a href="<?php echo BASE_URL; ?>/index.php" class="br-menu-link <?php echo $activo === 'dashboard' ? 'active' : ''; ?>">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
            <span class="menu-item-label">Dashboard</span>
          </div>
        </a>

        <a href="#" class="br-menu-link <?php echo $mant ? 'active show-sub' : ''; ?>">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
            <span class="menu-item-label">Mantenimiento</span>
            <i class="menu-item-arrow fa fa-angle-down"></i>
          </div>
        </a>
        <ul class="br-menu-sub nav flex-column" <?php echo $mant ? 'style="display:block;"' : ''; ?>>
          <li class="nav-item"><a href="<?php echo BASE_URL; ?>/view/MntProducto/index.php" class="nav-link <?php echo $activo === 'productos' ? 'active' : ''; ?>">Productos</a></li>
          <li class="nav-item"><a href="<?php echo BASE_URL; ?>/view/MntUsuario/index.php" class="nav-link <?php echo $activo === 'usuarios' ? 'active' : ''; ?>">Usuarios</a></li>
        </ul>

        <a href="<?php echo BASE_URL; ?>/controller/login.php?op=logout" class="br-menu-link">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-power tx-22"></i>
            <span class="menu-item-label">Cerrar sesión</span>
          </div>
        </a>

      </div>
      <br>
    </div>
    <!-- ########## END: LEFT PANEL ########## -->
