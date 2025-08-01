<?php
// pages/products.php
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
                <h1 class="h2">Product Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#productModal" onclick="openProductModal('create')">
                        <span data-feather="plus"></span> Add New Product
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-sm" id="productsTable">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Type</th>
                            <th scope="col">Model</th>
                            <th scope="col">Company</th>
                            <th scope="col">Storage</th>
                            <th scope="col">Stock</th>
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

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="productForm">
        <div class="modal-header">
          <h5 class="modal-title" id="productModalLabel">Add New Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="pro_id" name="pro_id">
            <div class="mb-3">
                <label for="pro_name" class="form-label">Product Name *</label>
                <input type="text" class="form-control" id="pro_name" name="pro_name" required>
            </div>
            <div class="mb-3">
                <label for="pro_desc" class="form-label">Description</label>
                <textarea class="form-control" id="pro_desc" name="pro_desc" rows="2"></textarea>
            </div>
            <div class="mb-3">
                <label for="pro_storage" class="form-label">Storage Location</label>
                <input type="text" class="form-control" id="pro_storage" name="pro_storage">
            </div>
            <div class="mb-3">
                <label for="pro_type" class="form-label">Type</label>
                <input type="text" class="form-control" id="pro_type" name="pro_type">
            </div>
            <div class="mb-3">
                <label for="pro_model" class="form-label">Model</label>
                <input type="text" class="form-control" id="pro_model" name="pro_model">
            </div>
            <div class="mb-3">
                <label for="pro_company" class="form-label">Company</label>
                <input type="text" class="form-control" id="pro_company" name="pro_company">
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    // app.js will handle the logic for this page
    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('productsTable')) { // Only run on products page
             loadProducts();
             setupProductForm();
        }
    });
</script>

<?php include '../includes/footer.php'; ?>