<?php
// pages/reports.php
require_once '../config/session.php';
require_once '../includes/functions.php';
requireLogin(); // Adjust role if needed
// requireRole('admin');

$pageTitle = 'Reports';
$pageSpecificCSS = '/inventory-management/assets/css/dashboard.css'; // Reuse dashboard styles
include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/navbar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Reports</h1>
            </div>

            <div class="card mb-4">
                <div class="card-header">Generate Report</div>
                <div class="card-body">
                    <form id="reportForm" class="row g-3">
                        <div class="col-md-4">
                            <label for="reportType" class="form-label">Report Type</label>
                            <select class="form-select" id="reportType" name="type" required>
                                <option value="summary">Stock Summary</option>
                                <option value="low_stock">Low Stock Items</option>
                                <option value="movement">Inventory Movement</option>
                                <option value="usage">Usage Analytics</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="startDate" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="startDate" name="start_date">
                        </div>
                        <div class="col-md-3">
                            <label for="endDate" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="endDate" name="end_date">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Generate</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span id="reportTitle">Report Output</span>
                    <div>
                        <button id="exportPdfBtn" class="btn btn-sm btn-outline-secondary me-2" disabled>Export PDF</button>
                        <button id="exportExcelBtn" class="btn btn-sm btn-outline-secondary me-2" disabled>Export Excel</button>
                        <button id="printBtn" class="btn btn-sm btn-outline-secondary" disabled>Print</button>
                    </div>
                </div>
                <div class="card-body">
                     <div id="reportContent">
                        <p class="text-muted">Select a report type and click "Generate" to view results.</p>
                        <!-- Report data will be loaded here -->
                    </div>
                     <div id="chartContainer" class="chart-container" style="display:none;">
                        <canvas id="reportChart"></canvas>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('reportForm')) {
        document.getElementById('reportForm').addEventListener('submit', generateReport);
        // Initialize button states
        updateButtonStates(false);
    }
});

let currentReportData = null;
let currentReportType = null;

function generateReport(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const params = new URLSearchParams(formData).toString();
    const reportType = formData.get('type');

    document.getElementById('reportContent').innerHTML = '<p>Loading...</p>';
    document.getElementById('chartContainer').style.display = 'none';
    updateButtonStates(false); // Disable buttons while loading

    fetch(`/inventory-management/api/inventory/reports.php?${params}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentReportData = data;
                currentReportType = reportType;
                displayReport(data);
                updateButtonStates(true); // Enable buttons after loading
            } else {
                document.getElementById('reportContent').innerHTML = `<p class="text-danger">Error: ${data.message}</p>`;
                updateButtonStates(false);
            }
        })
        .catch(error => {
            console.error('Report generation error:', error);
            document.getElementById('reportContent').innerHTML = '<p class="text-danger">An error occurred while generating the report.</p>';
            updateButtonStates(false);
        });
}

function displayReport(data) {
    const contentDiv = document.getElementById('reportContent');
    const chartContainer = document.getElementById('chartContainer');
    const chartCanvas = document.getElementById('reportChart');
    const reportTitle = document.getElementById('reportTitle');

    // Clear previous chart if exists
    if (window.reportChartInstance) {
        window.reportChartInstance.destroy();
    }

    let html = '';
    switch (data.type) {
        case 'summary':
            reportTitle.textContent = 'Stock Summary Report';
            html = `
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Model</th>
                                <th>Company</th>
                                <th>Quantity</th>
                                <th>Storage Location</th>
                                <th>Reorder Qty</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            data.data.forEach(item => {
                html += `
                    <tr>
                        <td>${item.pro_name}</td>
                        <td>${item.pro_model || 'N/A'}</td>
                        <td>${item.pro_company || 'N/A'}</td>
                        <td>${item.pro_qty !== null ? item.pro_qty : 'N/A'}</td>
                        <td>${item.in_stLoc || 'N/A'}</td>
                        <td>${item.rorder_qt !== null ? item.rorder_qt : 'N/A'}</td>
                    </tr>
                `;
            });
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            break;
        case 'low_stock':
            reportTitle.textContent = 'Low Stock Items Report';
            html = `
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Current Stock</th>
                                <th>Reorder Level</th>
                                <th>Storage Location</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            data.data.forEach(item => {
                html += `
                    <tr>
                        <td>${item.pro_name}</td>
                        <td>${item.pro_qty}</td>
                        <td>${item.rorder_qt}</td>
                        <td>${item.in_stLoc || 'N/A'}</td>
                    </tr>
                `;
            });
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            break;
        case 'movement':
             reportTitle.textContent = 'Inventory Movement Report';
             html = `
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Product ID</th>
                                <th>Quantity</th>
                                <th>Source/Destination</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            data.data.forEach(item => {
                const typeBadge = item.type === 'order' ? '<span class="badge bg-success">Order</span>' : '<span class="badge bg-warning">Issue</span>';
                html += `
                    <tr>
                        <td>${typeBadge}</td>
                        <td>${formatDate(item.date)}</td>
                        <td>${item.pro_id}</td>
                        <td>${item.pro_qty}</td>
                        <td>${item.source_dest}</td>
                    </tr>
                `;
            });
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            break;
        case 'usage':
            reportTitle.textContent = 'Usage Analytics Report';
            html = `
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Total Issued Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            data.data.forEach(item => {
                html += `
                    <tr>
                        <td>${item.pro_name}</td>
                        <td>${item.total_issued}</td>
                    </tr>
                `;
            });
            html += `
                        </tbody>
                    </table>
                </div>
            `;
             // Show chart for usage
            chartContainer.style.display = 'block';
            const ctx = chartCanvas.getContext('2d');
            const labels = data.data.map(item => item.pro_name);
            const values = data.data.map(item => item.total_issued);

            window.reportChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Issued Quantity',
                        data: values,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
            break;
        default:
            html = '<p>Unknown report type.</p>';
    }
    contentDiv.innerHTML = html;
}

function updateButtonStates(isEnabled) {
    document.getElementById('exportPdfBtn').disabled = !isEnabled;
    document.getElementById('exportExcelBtn').disabled = !isEnabled;
    document.getElementById('printBtn').disabled = !isEnabled;
}

// Placeholder functions for export/print
document.getElementById('exportPdfBtn').addEventListener('click', function() {
    alert('PDF Export functionality would be implemented here.');
    // Use libraries like jsPDF
});
document.getElementById('exportExcelBtn').addEventListener('click', function() {
     alert('Excel Export functionality would be implemented here.');
    // Use libraries like SheetJS
});
document.getElementById('printBtn').addEventListener('click', function() {
    window.print();
});

</script>

<?php include '../includes/footer.php'; ?>