<?php
// pages/dashboard.php
$pageSpecificCSS = '/inventory-management/assets/css/dashboard.css'; // Optional specific CSS
require_once '../config/session.php';
require_once '../includes/functions.php';
requireLogin();
include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/navbar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
                        <span data-feather="calendar"></span>
                        This week
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4" id="dashboard-stats">
                <div class="col-md-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Total Products</h5>
                            <h2 id="total-products">-</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <h5 class="card-title">Low Stock Items</h5>
                            <h2 id="low-stock-count">-</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Total Orders</h5>
                            <h2 id="total-orders">-</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <h5 class="card-title">Pending Issues</h5>
                            <h2 id="pending-issues">-</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and Tables -->
            <div class="row">
                <div class="col-md-8">
                    <h4>Inventory Overview</h4>
                    <canvas class="my-4 w-100" id="inventoryChart" width="900" height="380"></canvas>
                </div>
                <div class="col-md-4">
                    <h4>Recent Activity</h4>
                    <div class="list-group" id="recent-activity">
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">Order #123 Placed</h5>
                                <small>3 days ago</small>
                            </div>
                            <p class="mb-1">New order for 50 units of Product A.</p>
                            <small>By John Doe (Purchaser)</small>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">Issue #456 Approved</h5>
                                <small class="text-muted">1 week ago</small>
                            </div>
                            <p class="mb-1">20 units of Product B issued to IT Department.</p>
                            <small class="text-muted">By Jane Smith (Issuer)</small>
                        </a>
                        <!-- More activity items can be loaded dynamically -->
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Placeholder for dashboard specific JS if needed -->
<script src="/inventory-management/assets/js/dashboard.js"></script>
<?php include '../includes/footer.php'; ?>