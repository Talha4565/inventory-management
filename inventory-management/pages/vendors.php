<?php
// pages/vendors.php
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
                <h1 class="h2">Vendor Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#vendorModal" onclick="openVendorModal('create')">
                        <span data-feather="plus"></span> Add New Vendor
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-sm" id="vendorsTable">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">NTN</th>
                            <th scope="col">Contact Person</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Email</th>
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

<!-- Vendor Modal -->
<div class="modal fade" id="vendorModal" tabindex="-1" aria-labelledby="vendorModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="vendorForm">
        <div class="modal-header">
          <h5 class="modal-title" id="vendorModalLabel">Add New Vendor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="v_id" name="v_id">
            <div class="mb-3">
                <label for="v_name" class="form-label">Vendor Name *</label>
                <input type="text" class="form-control" id="v_name" name="v_name" required>
            </div>
            <div class="mb-3">
                <label for="v_NTN" class="form-label">NTN Number</label>
                <input type="text" class="form-control" id="v_NTN" name="v_NTN">
            </div>
            <div class="mb-3">
                <label for="v_cp" class="form-label">Contact Person</label>
                <input type="text" class="form-control" id="v_cp" name="v_cp">
            </div>
            <div class="mb-3">
                <label for="v_cn" class="form-label">Contact Number</label>
                <input type="text" class="form-control" id="v_cn" name="v_cn">
            </div>
            <div class="mb-3">
                <label for="v_email" class="form-label">Email</label>
                <input type="email" class="form-control" id="v_email" name="v_email">
            </div>
            <div class="mb-3">
                <label for="v_address" class="form-label">Address</label>
                <textarea class="form-control" id="v_address" name="v_address" rows="3"></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Vendor</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    // app.js will handle the logic for this page
    document.addEventListener('DOMContentLoaded', function () {
        loadVendors();
        setupVendorForm();
    });
</script>

<?php include '../includes/footer.php'; ?>