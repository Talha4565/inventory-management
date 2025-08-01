<?php
// pages/issues.php
require_once '../config/session.php';
require_once '../includes/functions.php';
requireLogin();
// Check role if needed (e.g., admin or issuer)
// requireRole('admin'); // Example: Uncomment if specific role is required

$pageSpecificCSS = ''; // Add if you create a specific CSS file later
include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/navbar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Inventory Issue Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#issueModal" onclick="openIssueModal('create')">
                        <span data-feather="plus"></span> Create New Issue
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-sm" id="issuesTable">
                    <thead>
                        <tr>
                            <th scope="col">Issue ID</th>
                            <th scope="col">Date</th>
                            <th scope="col">Employee</th>
                            <th scope="col">Department</th>
                            <th scope="col">Issuer</th>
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

<!-- Issue Modal (Header) -->
<div class="modal fade" id="issueModal" tabindex="-1" aria-labelledby="issueModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> <!-- Use modal-lg for more space -->
    <div class="modal-content">
      <form id="issueForm">
        <div class="modal-header">
          <h5 class="modal-title" id="issueModalLabel">Create New Issue</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="ii_id" name="ii_id">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="e_id" class="form-label">Employee *</label>
                    <select class="form-select" id="e_id" name="e_id" required>
                        <option value="">-- Select Employee --</option>
                        <!-- Options populated by JS -->
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="d_id" class="form-label">Department *</label>
                    <select class="form-select" id="d_id" name="d_id" required>
                        <option value="">-- Select Department --</option>
                        <!-- Options populated by JS -->
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="isu_id" class="form-label">Issuer *</label>
                    <select class="form-select" id="isu_id" name="isu_id" required>
                        <option value="">-- Select Issuer --</option>
                        <!-- Options populated by JS -->
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="issue_date" class="form-label">Issue Date *</label>
                    <input type="date" class="form-control" id="issue_date" name="issue_date" required>
                </div>
            </div>

            <!-- Issue Items Section -->
            <hr>
            <h6>Issue Items</h6>
            <div class="alert alert-info" id="stockInfoAlert" style="display:none;">
                <!-- Stock info will be shown here -->
            </div>
            <div class="table-responsive mb-3">
                <table class="table table-sm" id="issueItemsTable">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th style="width: 15%;">Available Stock</th>
                            <th style="width: 20%;">Quantity</th>
                            <th style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="issueItemsBody">
                        <!-- Items will be added here dynamically -->
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary mb-3" onclick="addIssueItemRow()">
                <span data-feather="plus"></span> Add Item
            </button>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Issue</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- View Issue Modal -->
<div class="modal fade" id="viewIssueModal" tabindex="-1" aria-labelledby="viewIssueModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewIssueModalLabel">Issue Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="issueDetailsContent">
            <!-- Issue details will be loaded here by JS -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <!-- <button type="button" class="btn btn-primary">Print Issue</button> -->
      </div>
    </div>
  </div>
</div>

<script>
    // app.js will handle the logic for this page
    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('issuesTable')) { // Only run on issues page
             loadIssues();
             loadIssueLookupData(); // Load employees, departments, issuers, products for dropdowns
             setupIssueForm();
        }
    });
</script>

<?php include '../includes/footer.php'; ?>