<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <!-- Bootstrap CSS -->
    <link href="/inventory-management/assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom styles -->
    <link href="/inventory-management/assets/css/style.css" rel="stylesheet">
    <?php if (isset($pageSpecificCSS)) { ?>
        <link href="<?php echo $pageSpecificCSS; ?>" rel="stylesheet">
    <?php } ?>
    <!-- jQuery -->
    <script src="/inventory-management/assets/js/jquery.min.js"></script>
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="/inventory-management/assets/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="/inventory-management/assets/js/chart.js"></script>
    <!-- Custom JS -->
    <script src="/inventory-management/assets/js/app.js"></script>
</head>
<body>
<?php
// This check prevents including the header twice if already included
if (!defined('HEADER_LOADED')) {
    define('HEADER_LOADED', true);
} else {
    return; // Stop execution if already loaded
}
?>
<!-- Navigation Bar -->