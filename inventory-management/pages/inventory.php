<?php
// pages/inventory.php
require_once '../config/session.php';
require_once '../includes/functions.php';
requireLogin(); // Ensure user is logged in
// Check role if needed (e.g., admin or purchaser)
// requireRole('admin'); // Example: Uncomment if specific role is required

$pageSpecificCSS = ''; // Add if you create a specific CSS file later
include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/navbar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Inventory Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary me-2" onclick="loadInventory('list')">
                        <span data-feather="refresh-cw"></span> Refresh
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#updateInventoryModal" onclick="openUpdateInventoryModal()">
                        <span data-feather="edit"></span> Update Stock
                    </button>
                </div>
            </div>

            <!-- Low Stock Alerts Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Low Stock Alerts</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm" id="lowStockTable">
                            <thead>
                                <tr>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Current Stock</th>
                                    <th scope="col">Reorder Level</th>
                                    <th scope="col">Storage Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded here by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Main Inventory Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Current Inventory Levels</h5>
                    <div>
                        <input type="text" id="inventorySearch" class="form-control form-control-sm" placeholder="Search products...">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm" id="inventoryTable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Model</th>
                                    <th scope="col">Company</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Storage Location</th>
                                    <th scope="col">Reorder Qty</th>
                                    <th scope="col">Min Order Qty</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded here by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Update Inventory Modal -->
<div class="modal fade" id="updateInventoryModal" tabindex="-1" aria-labelledby="updateInventoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="updateInventoryForm">
        <div class="modal-header">
          <h5 class="modal-title" id="updateInventoryModalLabel">Update Inventory Level</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label for="pro_id_select" class="form-label">Select Product *</label>
                <select class="form-select" id="pro_id_select" name="pro_id" required>
                    <option value="">-- Select a Product --</option>
                    <!-- Options will be populated by JS -->
                </select>
            </div>
            <div class="mb-3">
                <label for="new_qty" class="form-label">New Quantity *</label>
                <input type="number" class="form-control" id="new_qty" name="new_qty" min="0" required>
            </div>
            <div class="mb-3">
                <label for="in_stLoc" class="form-label">Storage Location</label>
                <input type="text" class="form-control" id="in_stLoc" name="in_stLoc">
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update Inventory</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    // app.js will handle the logic for this page
    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('inventoryTable')) { // Only run on inventory page
             loadInventory('list');
             loadInventory('low-stock');
             setupInventoryForm();
             setupInventorySearch();
        }
    });
</script>

<?php include '../includes/footer.php'; ?>