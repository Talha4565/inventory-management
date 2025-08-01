<?php
// pages/orders.php
require_once '../config/session.php';
require_once '../includes/functions.php';
requireLogin();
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
                <h1 class="h2">Purchase Order Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderModal" onclick="openOrderModal('create')">
                        <span data-feather="plus"></span> Create New Order
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-sm" id="ordersTable">
                    <thead>
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Date</th>
                            <th scope="col">Vendor</th>
                            <th scope="col">Purchaser</th>
                            <th scope="col">Challan No.</th>
                            <th scope="col">Items</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded here by JavaScript -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Order Modal (Header) -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> <!-- Use modal-lg for more space -->
    <div class="modal-content">
      <form id="orderForm">
        <div class="modal-header">
          <h5 class="modal-title" id="orderModalLabel">Create New Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="o_id" name="o_id">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="pur_id" class="form-label">Purchaser *</label>
                    <select class="form-select" id="pur_id" name="pur_id" required>
                        <option value="">-- Select Purchaser --</option>
                        <!-- Options populated by JS -->
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="v_id" class="form-label">Vendor *</label>
                    <select class="form-select" id="v_id" name="v_id" required>
                        <option value="">-- Select Vendor --</option>
                        <!-- Options populated by JS -->
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="o_date" class="form-label">Order Date *</label>
                    <input type="date" class="form-control" id="o_date" name="o_date" required>
                </div>
                <div class="col-md-6">
                    <label for="d_challan" class="form-label">Delivery Challan No.</label>
                    <input type="text" class="form-control" id="d_challan" name="d_challan">
                </div>
            </div>

            <!-- Order Items Section -->
            <hr>
            <h6>Order Items</h6>
            <div class="table-responsive mb-3">
                <table class="table table-sm" id="orderItemsTable">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th style="width: 20%;">Quantity</th>
                            <th style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="orderItemsBody">
                        <!-- Items will be added here dynamically -->
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary mb-3" onclick="addItemRow()">
                <span data-feather="plus"></span> Add Item
            </button>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Order</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- View Order Modal -->
<div class="modal fade" id="viewOrderModal" tabindex="-1" aria-labelledby="viewOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewOrderModalLabel">Order Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="orderDetailsContent">
            <!-- Order details will be loaded here by JS -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <!-- <button type="button" class="btn btn-primary">Print Order</button> -->
      </div>
    </div>
  </div>
</div>

<script>
    // app.js will handle the logic for this page
    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('ordersTable')) { // Only run on orders page
             loadOrders();
             loadOrderLookupData(); // Load vendors, purchasers, products for dropdowns
             setupOrderForm();
        }
    });
</script>

<?php include '../includes/footer.php'; ?>