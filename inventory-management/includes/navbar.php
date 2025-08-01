<?php
// includes/navbar.php
// Ensure session is started and user is logged in before including this
require_once $_SERVER['DOCUMENT_ROOT'] . '/inventory-management/config/session.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/inventory-management/includes/functions.php';
requireLogin();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/inventory-management/pages/dashboard.php">IMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="/inventory-management/pages/dashboard.php">Dashboard</a>
        </li>
        <?php if (userHasRole('admin') || userHasRole('purchaser')): ?>
        <li class="nav-item">
          <a class="nav-link" href="/inventory-management/pages/vendors.php">Vendors</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/inventory-management/pages/products.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/inventory-management/pages/inventory.php">Inventory</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/inventory-management/pages/orders.php">Orders</a>
        </li>
        <?php endif; ?>
        <?php if (userHasRole('admin') || userHasRole('issuer')): ?>
        <li class="nav-item">
          <a class="nav-link" href="/inventory-management/pages/issues.php">Issues</a>
        </li>
        <?php endif; ?>
        <?php if (userHasRole('admin')): ?>
        <li class="nav-item">
          <a class="nav-link" href="/inventory-management/admin/users.php">Users</a>
        </li>
        <?php endif; ?>
        <!-- <li class="nav-item">
          <a class="nav-link" href="/inventory-management/pages/reports.php">Reports</a>
        </li> -->
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <?php echo htmlspecialchars(getUsername()); ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="/inventory-management/api/auth/logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
\end{code}