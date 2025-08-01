// assets/js/app.js
// Consolidated JavaScript for the Inventory Management System

// --- Generic Utility Functions ---
function makeRequest(url, method = 'GET', data = null) {
    return fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        },
        body: data ? JSON.stringify(data) : null
    }).then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    });
}

function showNotification(message, type = 'success') {
    // Simple notification using Bootstrap alerts
    const alertPlaceholder = document.querySelector('.container-fluid') || document.body;
    const wrapper = document.createElement('div');
    wrapper.innerHTML = [
        `<div class="alert alert-${type} alert-dismissible" role="alert">`,
        `   <div>${message}</div>`,
        '   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>',
        '</div>'
    ].join('');

    alertPlaceholder.insertBefore(wrapper, alertPlaceholder.firstChild);

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        if (wrapper.parentNode) {
            wrapper.parentNode.removeChild(wrapper);
        }
    }, 5000);
}

function formatDate(dateString) {
    if (!dateString || dateString === '0000-00-00') {
        return 'N/A';
    }
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

function formatDateTime(dateTimeString) {
     if (!dateTimeString || dateTimeString === '0000-00-00 00:00:00') {
        return 'N/A';
     }
     const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
     return new Date(dateTimeString).toLocaleDateString(undefined, options);
}


// --- Dashboard Specific Logic ---
document.addEventListener('DOMContentLoaded', function() {
    // Check if we are on the dashboard page
    if (document.getElementById('dashboard-stats')) {
        loadDashboardStats();
        // loadLowStockAlerts(); // Implement if needed
        // loadInventoryChart(); // Implement if needed
    }
});

function loadDashboardStats() {
    // Use the newly created API endpoint
    makeRequest('/inventory-management/api/dashboard/stats.php')
        .then(data => {
            if (data.success) {
                document.getElementById('total-products').textContent = data.stats.total_products;
                document.getElementById('low-stock-count').textContent = data.stats.low_stock_count;
                document.getElementById('total-orders').textContent = data.stats.total_orders;
                document.getElementById('pending-issues').textContent = data.stats.pending_issues;
            } else {
                 console.error('Error loading dashboard stats:', data.message);
                 showNotification(`Error loading dashboard stats: ${data.message}`, 'danger');
                 // Optionally, show an error in the stat cards
                 document.getElementById('total-products').textContent = 'Error';
                 document.getElementById('low-stock-count').textContent = 'Error';
                 document.getElementById('total-orders').textContent = 'Error';
                 document.getElementById('pending-issues').textContent = 'Error';
            }
        })
        .catch(error => {
             console.error('Error fetching dashboard stats:', error);
             showNotification('Failed to load dashboard stats.', 'danger');
             document.getElementById('total-products').textContent = 'Error';
             document.getElementById('low-stock-count').textContent = 'Error';
             document.getElementById('total-orders').textContent = 'Error';
             document.getElementById('pending-issues').textContent = 'Error';
        });
}

// --- Vendor Management Logic ---
let currentVendorAction = 'create'; // 'create' or 'edit'

function loadVendors() {
    const tableBody = document.querySelector('#vendorsTable tbody');
    if (!tableBody) return; // Only run on vendor page

    tableBody.innerHTML = '<tr><td colspan="7">Loading...</td></tr>';

    makeRequest('/inventory-management/api/vendors/index.php')
        .then(data => {
            if (data.success) {
                tableBody.innerHTML = '';
                data.data.forEach((vendor, index) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${vendor.v_name}</td>
                        <td>${vendor.v_NTN || 'N/A'}</td>
                        <td>${vendor.v_cp || 'N/A'}</td>
                        <td>${vendor.v_cn || 'N/A'}</td>
                        <td>${vendor.v_email || 'N/A'}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="openVendorModal('edit', ${vendor.v_id})">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteVendor(${vendor.v_id})">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
                 if (data.data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="7">No vendors found.</td></tr>';
                }
            } else {
                tableBody.innerHTML = `<tr><td colspan="7">Error loading vendors: ${data.message}</td></tr>`;
                showNotification(`Error loading vendors: ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching vendors:', error);
            tableBody.innerHTML = '<tr><td colspan="7">Failed to load vendors.</td></tr>';
            showNotification('Failed to load vendors.', 'danger');
        });
}

function openVendorModal(action, vendorId = null) {
    currentVendorAction = action;
    const modal = new bootstrap.Modal(document.getElementById('vendorModal'));
    const form = document.getElementById('vendorForm');
    const modalTitle = document.getElementById('vendorModalLabel');

    // Reset form
    form.reset();
    document.getElementById('v_id').value = '';

    if (action === 'create') {
        modalTitle.textContent = 'Add New Vendor';
    } else if (action === 'edit' && vendorId) {
        modalTitle.textContent = 'Edit Vendor';
        // Fetch vendor data to populate the form
        makeRequest(`/inventory-management/api/vendors/view.php?v_id=${vendorId}`)
            .then(data => {
                if (data.success) {
                    const vendor = data.data;
                    document.getElementById('v_id').value = vendor.v_id;
                    document.getElementById('v_name').value = vendor.v_name;
                    document.getElementById('v_NTN').value = vendor.v_NTN || '';
                    document.getElementById('v_cp').value = vendor.v_cp || '';
                    document.getElementById('v_cn').value = vendor.v_cn || '';
                    document.getElementById('v_email').value = vendor.v_email || '';
                    document.getElementById('v_address').value = vendor.v_address || '';
                } else {
                    showNotification(`Error loading vendor: ${data.message}`, 'danger');
                    modal.hide();
                }
            })
            .catch(error => {
                console.error('Error fetching vendor for edit:', error);
                showNotification('Failed to load vendor details.', 'danger');
                modal.hide();
            });
    }
    modal.show();
}

function setupVendorForm() {
    const form = document.getElementById('vendorForm');
    if (!form) return; // Only run on vendor page

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        let url, method;
        if (currentVendorAction === 'create') {
            url = '/inventory-management/api/vendors/index.php';
            method = 'POST';
        } else { // edit
            url = '/inventory-management/api/vendors/edit.php';
            method = 'POST';
        }

        makeRequest(url, method, data)
            .then(responseData => {
                if (responseData.success) {
                    showNotification(responseData.message, 'success');
                    const modalEl = document.getElementById('vendorModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    loadVendors(); // Reload the vendor list
                } else {
                    showNotification(responseData.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error saving vendor:', error);
                showNotification('An error occurred while saving the vendor.', 'danger');
            });
    });
}

function deleteVendor(vendorId) {
    if (!confirm('Are you sure you want to delete this vendor?')) {
        return;
    }

    makeRequest('/inventory-management/api/vendors/delete.php', 'POST', { v_id: vendorId })
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                loadVendors(); // Reload the vendor list
            } else {
                showNotification(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error deleting vendor:', error);
            showNotification('An error occurred while deleting the vendor.', 'danger');
        });
}


// --- Product Management Logic ---
let currentProductAction = 'create'; // 'create' or 'edit'

function loadProducts() {
    const tableBody = document.querySelector('#productsTable tbody');
    if (!tableBody) return; // Only run on product page

    tableBody.innerHTML = '<tr><td colspan="9">Loading...</td></tr>';

    makeRequest('/inventory-management/api/products/index.php')
        .then(data => {
            if (data.success) {
                tableBody.innerHTML = '';
                data.data.forEach((product, index) => {
                    const row = document.createElement('tr');
                    // Truncate long descriptions
                    const desc = product.pro_desc ? (product.pro_desc.length > 50 ? product.pro_desc.substring(0, 50) + '...' : product.pro_desc) : 'N/A';
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${product.pro_name}</td>
                        <td>${desc}</td>
                        <td>${product.pro_type || 'N/A'}</td>
                        <td>${product.pro_model || 'N/A'}</td>
                        <td>${product.pro_company || 'N/A'}</td>
                        <td>${product.pro_storage || 'N/A'}</td>
                        <td>${product.current_stock !== null ? product.current_stock : 'N/A'}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="openProductModal('edit', ${product.pro_id})">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct(${product.pro_id})">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
                 if (data.data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="9">No products found.</td></tr>';
                }
            } else {
                tableBody.innerHTML = `<tr><td colspan="9">Error loading products: ${data.message}</td></tr>`;
                showNotification(`Error loading products: ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching products:', error);
            tableBody.innerHTML = '<tr><td colspan="9">Failed to load products.</td></tr>';
            showNotification('Failed to load products.', 'danger');
        });
}

function openProductModal(action, productId = null) {
    currentProductAction = action;
    const modal = new bootstrap.Modal(document.getElementById('productModal'));
    const form = document.getElementById('productForm');
    const modalTitle = document.getElementById('productModalLabel');

    // Reset form
    form.reset();
    document.getElementById('pro_id').value = '';

    if (action === 'create') {
        modalTitle.textContent = 'Add New Product';
    } else if (action === 'edit' && productId) {
        modalTitle.textContent = 'Edit Product';
        // Fetch product data to populate the form
        makeRequest(`/inventory-management/api/products/view.php?pro_id=${productId}`)
            .then(data => {
                if (data.success) {
                    const product = data.data;
                    document.getElementById('pro_id').value = product.pro_id;
                    document.getElementById('pro_name').value = product.pro_name;
                    document.getElementById('pro_desc').value = product.pro_desc || '';
                    document.getElementById('pro_storage').value = product.pro_storage || '';
                    document.getElementById('pro_type').value = product.pro_type || '';
                    document.getElementById('pro_model').value = product.pro_model || '';
                    document.getElementById('pro_company').value = product.pro_company || '';
                } else {
                    showNotification(`Error loading product: ${data.message}`, 'danger');
                    modal.hide();
                }
            })
            .catch(error => {
                console.error('Error fetching product for edit:', error);
                showNotification('Failed to load product details.', 'danger');
                modal.hide();
            });
    }
    modal.show();
}

function setupProductForm() {
    const form = document.getElementById('productForm');
    if (!form) return; // Only run on product page

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        // Simple client-side validation for required fields
        const name = document.getElementById('pro_name').value.trim();
        if (!name) {
            showNotification('Product Name is required.', 'danger');
            return;
        }

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        let url, method;
        if (currentProductAction === 'create') {
            url = '/inventory-management/api/products/index.php';
            method = 'POST';
        } else { // edit
            url = '/inventory-management/api/products/edit.php';
            method = 'POST';
        }

        makeRequest(url, method, data)
            .then(responseData => {
                if (responseData.success) {
                    showNotification(responseData.message, 'success');
                    const modalEl = document.getElementById('productModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    loadProducts(); // Reload the product list
                } else {
                    showNotification(responseData.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error saving product:', error);
                showNotification('An error occurred while saving the product.', 'danger');
            });
    });
}

function deleteProduct(productId) {
    if (!confirm('Are you sure you want to delete this product? This will also remove its inventory record and cannot be undone if it has been used in orders or issues.')) {
        return;
    }

    makeRequest('/inventory-management/api/products/delete.php', 'POST', { pro_id: productId })
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                loadProducts(); // Reload the product list
            } else {
                showNotification(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error deleting product:', error);
            showNotification('An error occurred while deleting the product.', 'danger');
        });
}


// --- Inventory Management Logic ---
let inventoryDataCache = []; // Cache for full inventory list to use in search and dropdown

function loadInventory(action = 'list') {
    const tableSelector = action === 'low-stock' ? '#lowStockTable tbody' : '#inventoryTable tbody';
    const tableBody = document.querySelector(tableSelector);
    if (!tableBody) return; // Only run on relevant pages

    tableBody.innerHTML = '<tr><td colspan="9">Loading...</td></tr>'; // Adjust colspan as needed

    makeRequest(`/inventory-management/api/inventory/index.php?action=${action}`)
        .then(data => {
            if (data.success) {
                tableBody.innerHTML = '';
                if (action === 'low-stock') {
                    data.data.forEach((item, index) => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${item.pro_name}</td>
                        <td>${item.pro_qty !== null ? item.pro_qty : 'N/A'}</td>
                        <td>${item.rorder_qt !== null ? item.rorder_qt : 'N/A'}</td>
                        <td>${item.in_stLoc || 'N/A'}</td>
                        `;
                        tableBody.appendChild(row);
                    });
                    if (data.data.length === 0) {
                        tableBody.innerHTML = '<tr><td colspan="4">No low stock items.</td></tr>';
                    }
                } else { // 'list' action
                    inventoryDataCache = data.data; // Cache data for search
                    populateProductDropdown(); // Populate dropdown in update modal
                    displayInventoryTable(data.data);
                }
            } else {
                tableBody.innerHTML = `<tr><td colspan="9">Error loading inventory: ${data.message}</td></tr>`;
                showNotification(`Error loading inventory: ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error(`Error fetching inventory (${action}):`, error);
            tableBody.innerHTML = '<tr><td colspan="9">Failed to load inventory.</td></tr>';
            showNotification('Failed to load inventory.', 'danger');
        });
}

function displayInventoryTable(data) {
    const tableBody = document.querySelector('#inventoryTable tbody');
    if (!tableBody) return;

    tableBody.innerHTML = '';
    data.forEach((item, index) => {
        const row = document.createElement('tr');
        // Assign a data attribute for easy searching
        row.setAttribute('data-product-name', item.pro_name.toLowerCase());
        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${item.pro_name}</td>
            <td>${item.pro_model || 'N/A'}</td>
            <td>${item.pro_company || 'N/A'}</td>
            <td>${item.pro_qty !== null ? item.pro_qty : 'N/A'}</td>
            <td>${item.in_stLoc || 'N/A'}</td>
            <td>${item.rorder_qt !== null ? item.rorder_qt : 'N/A'}</td>
            <td>${item.rminorder_qt !== null ? item.rminorder_qt : 'N/A'}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="openUpdateInventoryModal(${item.pro_id}, ${item.pro_qty}, '${item.in_stLoc || ''}')">Update</button>
            </td>
        `;
        tableBody.appendChild(row);
    });
    if (data.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="9">No inventory items found.</td></tr>';
    }
}


function populateProductDropdown() {
    const selectElement = document.getElementById('pro_id_select');
    if (!selectElement) return; // Only run on inventory page

    // Clear existing options except the first placeholder
    selectElement.innerHTML = '<option value="">-- Select a Product --</option>';

    inventoryDataCache.forEach(item => {
        const option = document.createElement('option');
        option.value = item.pro_id;
        // Display name and current stock in the dropdown
        option.textContent = `${item.pro_name} (Stock: ${item.pro_qty !== null ? item.pro_qty : 'N/A'})`;
        selectElement.appendChild(option);
    });
}

function openUpdateInventoryModal(proId = null, currentQty = null, currentLoc = null) {
    const modal = new bootstrap.Modal(document.getElementById('updateInventoryModal'));
    const form = document.getElementById('updateInventoryForm');
    const modalTitle = document.getElementById('updateInventoryModalLabel');

    // Reset form
    form.reset();

    if (proId && currentQty !== null) {
        modalTitle.textContent = 'Update Inventory Level';
        document.getElementById('pro_id_select').value = proId;
        document.getElementById('new_qty').value = currentQty;
        document.getElementById('in_stLoc').value = currentLoc || '';
        // Disable the product selection dropdown if editing from table row
        document.getElementById('pro_id_select').disabled = true;
    } else {
        modalTitle.textContent = 'Update Inventory Level';
        // Enable the product selection dropdown for manual update
        document.getElementById('pro_id_select').disabled = false;
    }
    modal.show();
}

function setupInventoryForm() {
    const form = document.getElementById('updateInventoryForm');
    if (!form) return; // Only run on inventory page

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const proId = document.getElementById('pro_id_select').value;
        const newQty = document.getElementById('new_qty').value;
        const inStLoc = document.getElementById('in_stLoc').value;

        if (!proId || newQty === '') {
            showNotification('Please select a product and enter a quantity.', 'danger');
            return;
        }

        const data = {
            pro_id: proId,
            new_qty: parseInt(newQty, 10),
            in_stLoc: inStLoc
        };

        makeRequest('/inventory-management/api/inventory/update.php', 'POST', data)
            .then(responseData => {
                if (responseData.success) {
                    showNotification(responseData.message, 'success');
                    const modalEl = document.getElementById('updateInventoryModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    // Reload inventory lists
                    loadInventory('list');
                    loadInventory('low-stock');
                } else {
                    showNotification(responseData.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error updating inventory:', error);
                showNotification('An error occurred while updating the inventory.', 'danger');
            });
    });
}

function setupInventorySearch() {
    const searchInput = document.getElementById('inventorySearch');
    if (!searchInput) return; // Only run on inventory page

    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#inventoryTable tbody tr');

        rows.forEach(row => {
            const productName = row.getAttribute('data-product-name');
            if (productName.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}


// --- Order Management Logic ---
let currentOrderAction = 'create'; // 'create' or 'edit'
let orderLookupData = { vendors: [], purchasers: [], products: [] }; // Cache for dropdown data
let currentOrderItems = []; // Local cache of items for the order being edited/created

function loadOrders() {
    const tableBody = document.querySelector('#ordersTable tbody');
    if (!tableBody) return; // Only run on orders page

    tableBody.innerHTML = '<tr><td colspan="7">Loading...</td></tr>';

    makeRequest('/inventory-management/api/orders/index.php')
        .then(data => {
            if (data.success) {
                tableBody.innerHTML = '';
                data.data.forEach((order, index) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${order.o_id}</td>
                        <td>${formatDate(order.o_date)}</td>
                        <td>${order.vendor_name}</td>
                        <td>${order.purchaser_name}</td>
                        <td>${order.d_challan || 'N/A'}</td>
                        <td><button class="btn btn-sm btn-outline-info" onclick="viewOrderDetails(${order.o_id})">View Items</button></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="openOrderModal('edit', ${order.o_id})">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteOrder(${order.o_id})">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
                 if (data.data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="7">No orders found.</td></tr>';
                }
            } else {
                tableBody.innerHTML = `<tr><td colspan="7">Error loading orders: ${data.message}</td></tr>`;
                showNotification(`Error loading orders: ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching orders:', error);
            tableBody.innerHTML = '<tr><td colspan="7">Failed to load orders.</td></tr>';
            showNotification('Failed to load orders.', 'danger');
        });
}

function loadOrderLookupData() {
    makeRequest('/inventory-management/api/orders/lookup_data.php')
        .then(data => {
            if (data.success) {
                orderLookupData = data.data;
                populateOrderDropdowns();
            } else {
                console.error('Error loading order lookup data:', data.message);
                showNotification(`Error loading lookup  ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching order lookup ', error);
            showNotification('Failed to load order lookup data.', 'danger');
        });
}

function populateOrderDropdowns() {
    const vendorSelect = document.getElementById('v_id');
    const purchaserSelect = document.getElementById('pur_id');
    const productSelectTemplate = document.getElementById('productSelectTemplate'); // Hidden template

    if (!vendorSelect || !purchaserSelect) return; // Only run on orders page

    // Clear existing options except the first placeholder
    vendorSelect.innerHTML = '<option value="">-- Select Vendor --</option>';
    purchaserSelect.innerHTML = '<option value="">-- Select Purchaser --</option>';

    orderLookupData.vendors.forEach(vendor => {
        const option = document.createElement('option');
        option.value = vendor.v_id;
        option.textContent = vendor.v_name;
        vendorSelect.appendChild(option);
    });

    orderLookupData.purchasers.forEach(purchaser => {
        const option = document.createElement('option');
        option.value = purchaser.pur_id;
        // Display name, fallback to username if pur_name is empty
        option.textContent = purchaser.pur_name || purchaser.u_name;
        purchaserSelect.appendChild(option);
    });

    // Populate the hidden product select template for item rows
    if (productSelectTemplate) {
        productSelectTemplate.innerHTML = '<option value="">-- Select Product --</option>';
        orderLookupData.products.forEach(product => {
            const option = document.createElement('option');
            option.value = product.pro_id;
            // Display name and model
            option.textContent = `${product.pro_name} ${product.pro_model ? `(${product.pro_model})` : ''}`;
            productSelectTemplate.appendChild(option);
        });
    }
}

function openOrderModal(action, orderId = null) {
    currentOrderAction = action;
    const modal = new bootstrap.Modal(document.getElementById('orderModal'));
    const form = document.getElementById('orderForm');
    const modalTitle = document.getElementById('orderModalLabel');

    // Reset form and items
    form.reset();
    document.getElementById('o_id').value = '';
    currentOrderItems = [];
    clearOrderItemsTable();

    if (action === 'create') {
        modalTitle.textContent = 'Create New Order';
        // Set today's date as default
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('o_date').value = today;
    } else if (action === 'edit' && orderId) {
        modalTitle.textContent = 'Edit Order';
        loadOrderForEdit(orderId);
    }
    modal.show();
}

function loadOrderForEdit(orderId) {
    makeRequest(`/inventory-management/api/orders/view.php?o_id=${orderId}`)
        .then(data => {
            if (data.success) {
                const order = data.data;
                document.getElementById('o_id').value = order.o_id;
                document.getElementById('pur_id').value = order.pur_id;
                document.getElementById('v_id').value = order.v_id;
                document.getElementById('o_date').value = order.o_date;
                document.getElementById('d_challan').value = order.d_challan || '';

                // Load items
                currentOrderItems = order.items;
                displayOrderItemsInTable();
            } else {
                showNotification(`Error loading order: ${data.message}`, 'danger');
                const modalEl = document.getElementById('orderModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();
            }
        })
        .catch(error => {
            console.error('Error fetching order for edit:', error);
            showNotification('Failed to load order details.', 'danger');
            const modalEl = document.getElementById('orderModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();
        });
}

function setupOrderForm() {
    const form = document.getElementById('orderForm');
    if (!form) return; // Only run on orders page

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Simple client-side validation for header
        const purId = document.getElementById('pur_id').value;
        const vId = document.getElementById('v_id').value;
        const oDate = document.getElementById('o_date').value;

        if (!purId || !vId || !oDate) {
            showNotification('Please fill in all required header fields (Purchaser, Vendor, Date).', 'danger');
            return;
        }

        if (currentOrderItems.length === 0) {
             showNotification('Please add at least one item to the order.', 'danger');
             return;
        }

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        // Add items to data
        data.items = currentOrderItems;

        let url, method;
        if (currentOrderAction === 'create') {
            url = '/inventory-management/api/orders/index.php';
            method = 'POST';
        } else { // edit (for now, editing the header is enough, items are managed separately)
            // For simplicity, we treat edit as saving the header and items together
            // A more complex system might have separate endpoints for header and items
            url = '/inventory-management/api/orders/index.php'; // Reuse create endpoint or make a specific edit one
            method = 'POST'; // Or PATCH/PUT if you create a specific edit endpoint
             // For this example, we'll assume the backend handles updates if o_id is present
        }

        // Send only header data in the main request for now
        // Items will be handled separately or in a more complex way in a real app
        // This simplified version sends the whole order data

        makeRequest(url, method, data)
            .then(responseData => {
                if (responseData.success) {
                    showNotification(responseData.message, 'success');
                    const modalEl = document.getElementById('orderModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    loadOrders(); // Reload the order list
                } else {
                    showNotification(responseData.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error saving order:', error);
                showNotification('An error occurred while saving the order.', 'danger');
            });
    });
}

function addItemRow() {
    const tbody = document.getElementById('orderItemsBody');
    if (!tbody) return;

    const newRow = document.createElement('tr');
    const rowId = 'item-row-' + Date.now(); // Unique ID for the row
    newRow.id = rowId;

    // Clone the product select template
    const productSelectClone = document.getElementById('productSelectTemplate').cloneNode(true);
    productSelectClone.id = ''; // Remove id from clone
    productSelectClone.classList.remove('d-none'); // Make it visible
    productSelectClone.required = true;

    newRow.innerHTML = `
        <td>
            ${productSelectClone.outerHTML}
        </td>
        <td>
            <input type="number" class="form-control form-control-sm item-qty" min="1" value="1" required>
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItemRow('${rowId}')">Remove</button>
        </td>
    `;
    tbody.appendChild(newRow);
}

function removeItemRow(rowId) {
    const row = document.getElementById(rowId);
    if (row) {
        row.remove();
        // Also remove from local cache if it was an existing item
        // This part needs more logic to track item IDs properly for edit
        // For simplicity in this example, we rely on full form submission
    }
}

function clearOrderItemsTable() {
    const tbody = document.getElementById('orderItemsBody');
    if (tbody) {
        tbody.innerHTML = '';
    }
}

function displayOrderItemsInTable() {
    clearOrderItemsTable();
    const tbody = document.getElementById('orderItemsBody');
    if (!tbody) return;

    currentOrderItems.forEach(item => {
        const newRow = document.createElement('tr');
        const rowId = 'item-row-' + item.oi_id; // Use actual item ID if editing
        newRow.id = rowId;

        // Find product name for display
        const product = orderLookupData.products.find(p => p.pro_id == item.pro_id);
        const productText = product ? `${product.pro_name} ${product.pro_model ? `(${product.pro_model})` : ''}` : 'Unknown Product';

        newRow.innerHTML = `
            <td>${productText}</td>
            <td>${item.pro_qty}</td>
            <td>
                <!-- For a fully editable item list, you'd have edit buttons here -->
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItemRow('${rowId}', ${item.oi_id})">Remove</button>
            </td>
        `;
        tbody.appendChild(newRow);
    });
}


function deleteOrder(orderId) {
    if (!confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
        return;
    }

    makeRequest('/inventory-management/api/orders/delete.php', 'POST', { o_id: orderId })
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                loadOrders(); // Reload the order list
            } else {
                showNotification(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error deleting order:', error);
            showNotification('An error occurred while deleting the order.', 'danger');
        });
}

function viewOrderDetails(orderId) {
    makeRequest(`/inventory-management/api/orders/view.php?o_id=${orderId}`)
        .then(data => {
            if (data.success) {
                const order = data.data;
                const modalContent = document.getElementById('orderDetailsContent');
                if (modalContent) {
                    let itemsHtml = '<ul class="list-group">';
                    if (order.items && order.items.length > 0) {
                        order.items.forEach(item => {
                            itemsHtml += `<li class="list-group-item">${item.pro_name} - Quantity: ${item.pro_qty}</li>`;
                        });
                    } else {
                        itemsHtml += '<li class="list-group-item">No items in this order.</li>';
                    }
                    itemsHtml += '</ul>';

                    modalContent.innerHTML = `
                        <h5>Order #${order.o_id}</h5>
                        <p><strong>Date:</strong> ${formatDate(order.o_date)}</p>
                        <p><strong>Vendor:</strong> ${order.vendor_name}</p>
                        <p><strong>Purchaser:</strong> ${order.purchaser_name}</p>
                        <p><strong>Challan No.:</strong> ${order.d_challan || 'N/A'}</p>
                        <h6>Items:</h6>
                        ${itemsHtml}
                    `;
                    const modal = new bootstrap.Modal(document.getElementById('viewOrderModal'));
                    modal.show();
                }
            } else {
                showNotification(`Error loading order details: ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching order details:', error);
            showNotification('Failed to load order details.', 'danger');
        });
}


// --- Issue Management Logic ---
let currentIssueAction = 'create'; // 'create' or 'edit'
let issueLookupData = { employees: [], departments: [], issuers: [], products: [] }; // Cache for dropdown data
let currentIssueItems = []; // Local cache of items for the issue being edited/created

function loadIssues() {
    const tableBody = document.querySelector('#issuesTable tbody');
    if (!tableBody) return; // Only run on issues page

    tableBody.innerHTML = '<tr><td colspan="7">Loading...</td></tr>';

    makeRequest('/inventory-management/api/issues/index.php')
        .then(data => {
            if (data.success) {
                tableBody.innerHTML = '';
                data.data.forEach((issue, index) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${issue.ii_id}</td>
                        <td>${formatDate(issue.issue_date)}</td>
                        <td>${issue.employee_name || 'N/A'}</td>
                        <td>${issue.department_name || 'N/A'}</td>
                        <td>${issue.issuer_name || 'N/A'}</td>
                        <td><button class="btn btn-sm btn-outline-info" onclick="viewIssueDetails(${issue.ii_id})">View Items</button></td>
                        <td>
                            <!-- <button class="btn btn-sm btn-outline-primary" onclick="openIssueModal('edit', ${issue.ii_id})">Edit</button> -->
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteIssue(${issue.ii_id})">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
                 if (data.data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="7">No issues found.</td></tr>';
                }
            } else {
                tableBody.innerHTML = `<tr><td colspan="7">Error loading issues: ${data.message}</td></tr>`;
                showNotification(`Error loading issues: ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching issues:', error);
            tableBody.innerHTML = '<tr><td colspan="7">Failed to load issues.</td></tr>';
            showNotification('Failed to load issues.', 'danger');
        });
}

function loadIssueLookupData() {
    makeRequest('/inventory-management/api/issues/lookup_data.php')
        .then(data => {
            if (data.success) {
                issueLookupData = data.data;
                populateIssueDropdowns();
            } else {
                console.error('Error loading issue lookup data:', data.message);
                showNotification(`Error loading lookup  ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching issue lookup data:', error);
            showNotification('Failed to load issue lookup data.', 'danger');
        });
}

function populateIssueDropdowns() {
    const empSelect = document.getElementById('e_id');
    const deptSelect = document.getElementById('d_id');
    const issuerSelect = document.getElementById('isu_id');
    const productSelectTemplate = document.getElementById('issueProductSelectTemplate'); // Hidden template

    if (!empSelect || !deptSelect || !issuerSelect) return; // Only run on issues page

    // Clear existing options except the first placeholder
    empSelect.innerHTML = '<option value="">-- Select Employee --</option>';
    deptSelect.innerHTML = '<option value="">-- Select Department --</option>';
    issuerSelect.innerHTML = '<option value="">-- Select Issuer --</option>';

    issueLookupData.employees.forEach(emp => {
        const option = document.createElement('option');
        option.value = emp.e_id;
        option.textContent = `${emp.e_name} ${emp.e_desing ? `(${emp.e_desing})` : ''} ${emp.d_name ? `[${emp.d_name}]` : ''}`;
        empSelect.appendChild(option);
    });

    issueLookupData.departments.forEach(dept => {
        const option = document.createElement('option');
        option.value = dept.d_id;
        option.textContent = dept.d_name;
        deptSelect.appendChild(option);
    });

    issueLookupData.issuers.forEach(issuer => {
        const option = document.createElement('option');
        option.value = issuer.isu_id;
        option.textContent = `${issuer.isu_name} ${issuer.isu_desing ? `(${issuer.isu_desing})` : ''}`;
        issuerSelect.appendChild(option);
    });

    // Populate the hidden product select template for item rows
    if (productSelectTemplate) {
        productSelectTemplate.innerHTML = '<option value="">-- Select Product --</option>';
        issueLookupData.products.forEach(product => {
            const option = document.createElement('option');
            option.value = product.pro_id;
            // Display name, model, and stock
            option.textContent = `${product.pro_name} ${product.pro_model ? `(${product.pro_model})` : ''} (Stock: ${product.stock !== null ? product.stock : 'N/A'})`;
            // Store stock in a data attribute for easy access
            option.setAttribute('data-stock', product.stock !== null ? product.stock : '0');
            productSelectTemplate.appendChild(option);
        });
    }
}

function openIssueModal(action, issueId = null) {
    currentIssueAction = action;
    const modal = new bootstrap.Modal(document.getElementById('issueModal'));
    const form = document.getElementById('issueForm');
    const modalTitle = document.getElementById('issueModalLabel');

    // Reset form and items
    form.reset();
    document.getElementById('ii_id').value = '';
    currentIssueItems = [];
    clearIssueItemsTable();

    if (action === 'create') {
        modalTitle.textContent = 'Create New Issue';
        // Set today's date as default
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('issue_date').value = today;
    } else if (action === 'edit' && issueId) {
        modalTitle.textContent = 'Edit Issue';
        loadIssueForEdit(issueId);
    }
    modal.show();
}

function loadIssueForEdit(issueId) {
    makeRequest(`/inventory-management/api/issues/view.php?ii_id=${issueId}`)
        .then(data => {
            if (data.success) {
                const issue = data.data;
                document.getElementById('ii_id').value = issue.ii_id;
                document.getElementById('e_id').value = issue.e_id;
                document.getElementById('d_id').value = issue.d_id;
                document.getElementById('isu_id').value = issue.isu_id;
                document.getElementById('issue_date').value = issue.issue_date;

                // Load items
                currentIssueItems = issue.items;
                displayIssueItemsInTable();
            } else {
                showNotification(`Error loading issue: ${data.message}`, 'danger');
                const modalEl = document.getElementById('issueModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();
            }
        })
        .catch(error => {
            console.error('Error fetching issue for edit:', error);
            showNotification('Failed to load issue details.', 'danger');
            const modalEl = document.getElementById('issueModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();
        });
}

function setupIssueForm() {
    const form = document.getElementById('issueForm');
    if (!form) return; // Only run on issues page

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Simple client-side validation for header
        const eId = document.getElementById('e_id').value;
        const dId = document.getElementById('d_id').value;
        const isuId = document.getElementById('isu_id').value;
        const issueDate = document.getElementById('issue_date').value;

        if (!eId || !dId || !isuId || !issueDate) {
            showNotification('Please fill in all required header fields (Employee, Department, Issuer, Date).', 'danger');
            return;
        }

        if (currentIssueItems.length === 0) {
             showNotification('Please add at least one item to the issue.', 'danger');
             return;
        }

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        let url, method;
        if (currentIssueAction === 'create') {
            url = '/inventory-management/api/issues/index.php';
            method = 'POST';
        } else { // edit
            url = '/inventory-management/api/issues/index.php'; // Simplified, might need a specific edit endpoint
            method = 'POST';
        }

        // Send header data first
        makeRequest(url, method, data)
            .then(responseData => {
                if (responseData.success && responseData.ii_id) {
                    // If creating, we get the new ii_id. If editing, we assume ii_id is already known.
                    const ii_id = responseData.ii_id || data.ii_id;
                    // Now add items one by one
                    // In a more robust system, you'd batch these or have a single endpoint handling both.
                    return addIssueItemsSequentially(ii_id, currentIssueItems);
                } else if (responseData.success) {
                    // If editing and header save was successful (no new items to add via this form logic)
                     return Promise.resolve({success: true, message: "Issue header updated."});
                } else {
                     throw new Error(responseData.message);
                }
            })
            .then(finalResponse => {
                 if (finalResponse.success) {
                    showNotification(finalResponse.message || 'Issue saved successfully.', 'success');
                    const modalEl = document.getElementById('issueModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    loadIssues(); // Reload the issue list
                 } else {
                     throw new Error(finalResponse.message);
                 }
            })
            .catch(error => {
                console.error('Error saving issue:', error);
                showNotification(`An error occurred while saving the issue: ${error.message}`, 'danger');
            });
    });
}

// Helper function to add items one by one (sequential processing)
function addIssueItemsSequentially(ii_id, items) {
    // This is a simplified approach. A better way is a single API call for all items.
    if (items.length === 0) {
        return Promise.resolve({success: true, message: "Issue created successfully."});
    }

    const item = items[0];
    const itemData = {
        ii_id: ii_id,
        pro_id: item.pro_id,
        pro_qty: item.pro_qty
    };

    return makeRequest('/inventory-management/api/issues/items.php', 'POST', itemData)
        .then(response => {
            if (response.success) {
                // Process next item
                return addIssueItemsSequentially(ii_id, items.slice(1));
            } else {
                throw new Error(response.message);
            }
        });
}


function addIssueItemRow() {
    const tbody = document.getElementById('issueItemsBody');
    if (!tbody) return;

    const newRow = document.createElement('tr');
    const rowId = 'issue-item-row-' + Date.now(); // Unique ID for the row
    newRow.id = rowId;

    // Clone the product select template
    const productSelectClone = document.getElementById('issueProductSelectTemplate').cloneNode(true);
    productSelectClone.id = ''; // Remove id from clone
    productSelectClone.classList.remove('d-none'); // Make it visible
    productSelectClone.required = true;

    // Add event listener to the cloned select to show stock info
    productSelectClone.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const stock = selectedOption.getAttribute('data-stock') || '0';
        const stockAlert = document.getElementById('stockInfoAlert');
        if (stockAlert && this.value) {
            stockAlert.textContent = `Available Stock for selected item: ${stock}`;
            stockAlert.style.display = 'block';
        } else if (stockAlert) {
             stockAlert.style.display = 'none';
        }

        // Also update the max attribute of the quantity input in this row
        const qtyInput = this.closest('tr').querySelector('.item-qty');
        if (qtyInput) {
            qtyInput.max = stock;
            // Optional: Warn if user tries to enter more than stock
        }
    });

    newRow.innerHTML = `
        <td>
            ${productSelectClone.outerHTML}
        </td>
        <td class="available-stock">-</td>
        <td>
            <input type="number" class="form-control form-control-sm item-qty" min="1" value="1" required>
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeIssueItemRow('${rowId}')">Remove</button>
        </td>
    `;
    tbody.appendChild(newRow);

    // Add event listener to the newly added select (since cloneNode doesn't copy event listeners)
    const addedSelect = newRow.querySelector('select');
    if (addedSelect) {
        addedSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stock = selectedOption.getAttribute('data-stock') || '0';
            const stockCell = this.closest('tr').querySelector('.available-stock');
            if (stockCell) {
                stockCell.textContent = stock;
            }

            const stockAlert = document.getElementById('stockInfoAlert');
            if (stockAlert && this.value) {
                stockAlert.textContent = `Available Stock for selected item: ${stock}`;
                stockAlert.style.display = 'block';
            } else if (stockAlert) {
                 stockAlert.style.display = 'none';
            }

            const qtyInput = this.closest('tr').querySelector('.item-qty');
            if (qtyInput) {
                qtyInput.max = stock;
            }
        });
    }
}

function removeIssueItemRow(rowId) {
    const row = document.getElementById(rowId);
    if (row) {
        row.remove();
        // Also remove from local cache if it was an existing item
        // This part needs more logic to track item IDs properly for edit
        // For simplicity in this example, we rely on full form submission
    }
}

function clearIssueItemsTable() {
    const tbody = document.getElementById('issueItemsBody');
    if (tbody) {
        tbody.innerHTML = '';
    }
    const stockAlert = document.getElementById('stockInfoAlert');
    if (stockAlert) {
        stockAlert.style.display = 'none';
    }
}

function displayIssueItemsInTable() {
    clearIssueItemsTable();
    const tbody = document.getElementById('issueItemsBody');
    if (!tbody) return;

    currentIssueItems.forEach(item => {
        const newRow = document.createElement('tr');
        const rowId = 'issue-item-row-' + item.iip_id; // Use actual item ID if editing
        newRow.id = rowId;

        // Find product name and stock for display
        const product = issueLookupData.products.find(p => p.pro_id == item.pro_id);
        const productText = product ? `${product.pro_name} ${product.pro_model ? `(${product.pro_model})` : ''}` : 'Unknown Product';
        const availableStock = product ? (product.stock !== null ? product.stock : 'N/A') : 'N/A';

        newRow.innerHTML = `
            <td>${productText}</td>
            <td>${availableStock}</td>
            <td>${item.pro_qty}</td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeIssueItemRow('${rowId}', ${item.iip_id})">Remove</button>
            </td>
        `;
        tbody.appendChild(newRow);
    });
}


function deleteIssue(issueId) {
    if (!confirm('Are you sure you want to delete this issue record? This will revert the inventory changes. This action cannot be undone.')) {
        return;
    }

    makeRequest('/inventory-management/api/issues/delete.php', 'POST', { ii_id: issueId })
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                loadIssues(); // Reload the issue list
            } else {
                showNotification(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error deleting issue:', error);
            showNotification('An error occurred while deleting the issue.', 'danger');
        });
}

function viewIssueDetails(issueId) {
    makeRequest(`/inventory-management/api/issues/view.php?ii_id=${issueId}`)
        .then(data => {
            if (data.success) {
                const issue = data.data;
                const modalContent = document.getElementById('issueDetailsContent');
                if (modalContent) {
                    let itemsHtml = '<ul class="list-group">';
                    if (issue.items && issue.items.length > 0) {
                        issue.items.forEach(item => {
                            itemsHtml += `<li class="list-group-item">${item.pro_name} - Quantity: ${item.pro_qty}</li>`;
                        });
                    } else {
                        itemsHtml += '<li class="list-group-item">No items in this issue.</li>';
                    }
                    itemsHtml += '</ul>';

                    modalContent.innerHTML = `
                        <h5>Issue #${issue.ii_id}</h5>
                        <p><strong>Date:</strong> ${formatDate(issue.issue_date)}</p>
                        <p><strong>Employee:</strong> ${issue.employee_name || 'N/A'}</p>
                        <p><strong>Department:</strong> ${issue.department_name || 'N/A'}</p>
                        <p><strong>Issuer:</strong> ${issue.issuer_name || 'N/A'}</p>
                        <h6>Items:</h6>
                        ${itemsHtml}
                    `;
                    const modal = new bootstrap.Modal(document.getElementById('viewIssueModal'));
                    modal.show();
                }
            } else {
                showNotification(`Error loading issue details: ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching issue details:', error);
            showNotification('Failed to load issue details.', 'danger');
        });
}


// --- User Management Logic (Admin) ---
let currentUserAction = 'create'; // 'create' or 'edit'

function loadUsers() {
    // Check if we are on the admin users page
    const tableBody = document.querySelector('#usersTable tbody');
    if (!tableBody) return; // Only run on users page

    tableBody.innerHTML = '<tr><td colspan="5">Loading...</td></tr>';

    makeRequest('/inventory-management/admin/api/users/index.php')
        .then(data => {
            if (data.success) {
                tableBody.innerHTML = '';
                data.data.forEach((user, index) => {
                    // Format roles array for display
                    const rolesDisplay = user.roles ? user.roles.join(', ') : 'None';
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${user.u_name}</td>
                        <td>${rolesDisplay}</td>
                        <td>${formatDate(user.add_date)}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="openUserModal('edit', ${user.u_id})">Edit</button>
                            <!-- Prevent self-deletion is handled by the backend -->
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteUser(${user.u_id})">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
                 if (data.data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="5">No users found.</td></tr>';
                }
            } else {
                tableBody.innerHTML = `<tr><td colspan="5">Error loading users: ${data.message}</td></tr>`;
                showNotification(`Error loading users: ${data.message}`, 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching users:', error);
            tableBody.innerHTML = '<tr><td colspan="5">Failed to load users.</td></tr>';
            showNotification('Failed to load users.', 'danger');
        });
}

function openUserModal(action, userId = null) {
    currentUserAction = action;
    const modal = new bootstrap.Modal(document.getElementById('userModal'));
    const form = document.getElementById('userForm');
    const modalTitle = document.getElementById('userModalLabel');
    const passwordField = document.getElementById('u_password');
    const passwordHelpBlock = document.getElementById('passwordHelpBlock');

    // Reset form
    form.reset();
    document.getElementById('u_id').value = '';

    // Uncheck all role checkboxes
    document.querySelectorAll('input[name="roles[]"]').forEach(checkbox => {
        checkbox.checked = false;
    });

    if (action === 'create') {
        modalTitle.textContent = 'Add New User';
        passwordField.required = true;
        if (passwordHelpBlock) {
            passwordHelpBlock.textContent = '(Required for new users.)';
        }
    } else if (action === 'edit' && userId) {
        modalTitle.textContent = 'Edit User';
        passwordField.required = false; // Password is optional for editing
        if (passwordHelpBlock) {
            passwordHelpBlock.textContent = '(Leave blank to keep current password.)';
        }
        // Fetch user data to populate the form
        makeRequest(`/inventory-management/admin/api/users/view.php?u_id=${userId}`)
            .then(data => {
                if (data.success) {
                    const user = data.data;
                    document.getElementById('u_id').value = user.u_id;
                    document.getElementById('u_name').value = user.u_name;

                    // Check roles checkboxes
                    if (user.roles && Array.isArray(user.roles)) {
                        user.roles.forEach(role => {
                            const checkbox = document.getElementById(`role_${role}`);
                            if (checkbox) {
                                checkbox.checked = true;
                            }
                        });
                    }
                } else {
                    showNotification(`Error loading user: ${data.message}`, 'danger');
                    modal.hide();
                }
            })
            .catch(error => {
                console.error('Error fetching user for edit:', error);
                showNotification('Failed to load user details.', 'danger');
                modal.hide();
            });
    }
    modal.show();
}

function setupUserForm() {
    const form = document.getElementById('userForm');
    if (!form) return; // Only run on users page

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        // Handle roles array correctly
        const roles = formData.getAll('roles[]');
        const data = Object.fromEntries(formData.entries());
        data.roles = roles; // Override roles with the array

        // Simple client-side validation
        if (!data.u_name) {
            showNotification('Username is required.', 'danger');
            return;
        }
        if (currentUserAction === 'create' && !data.u_password) {
             showNotification('Password is required for new users.', 'danger');
             return;
        }

        let url, method;
        if (currentUserAction === 'create') {
            url = '/inventory-management/admin/api/users/index.php';
            method = 'POST';
        } else { // edit
            url = '/inventory-management/admin/api/users/edit.php';
            method = 'POST';
        }

        makeRequest(url, method, data)
            .then(responseData => {
                if (responseData.success) {
                    showNotification(responseData.message, 'success');
                    const modalEl = document.getElementById('userModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    loadUsers(); // Reload the user list
                } else {
                    showNotification(responseData.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error saving user:', error);
                showNotification('An error occurred while saving the user.', 'danger');
            });
    });
}

function deleteUser(userId) {
    // The backend prevents self-deletion, but a user-friendly check is nice
    // We could check userId against a global JS variable set on login if needed.
    if (!confirm('Are you sure you want to delete this user?')) {
        return;
    }

    makeRequest('/inventory-management/admin/api/users/delete.php', 'POST', { u_id: userId })
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                loadUsers(); // Reload the user list
            } else {
                showNotification(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error deleting user:', error);
            showNotification('An error occurred while deleting the user.', 'danger');
        });
}


// --- Ensure event listeners are attached correctly for ALL modules ---
document.addEventListener('DOMContentLoaded', function () {
    // Vendor page logic
    if (document.getElementById('vendorsTable')) {
        loadVendors();
        setupVendorForm();
    }
    // Product page logic
    if (document.getElementById('productsTable')) {
        loadProducts();
        setupProductForm();
    }
    // Inventory page logic
    if (document.getElementById('inventoryTable')) {
        loadInventory('list');
        loadInventory('low-stock');
        setupInventoryForm();
        setupInventorySearch();
    }
    // Order page logic
    if (document.getElementById('ordersTable')) {
        loadOrders();
        loadOrderLookupData();
        setupOrderForm();
    }
    // Issue page logic
    if (document.getElementById('issuesTable')) {
        loadIssues();
        loadIssueLookupData();
        setupIssueForm();
    }
    // Admin User page logic
    if (document.getElementById('usersTable')) {
         loadUsers();
         setupUserForm();
    }
    // Dashboard logic
    if (document.getElementById('dashboard-stats')) {
        loadDashboardStats();
    }
});

// --- Add hidden templates for the product select dropdowns ---
// This should be added to the orders.php and issues.php pages.
// For now, we add it dynamically via JS to keep changes minimal.
document.addEventListener('DOMContentLoaded', function () {
    if (document.getElementById('ordersTable')) { // Only on orders page
        // Check if template already exists to avoid duplicates
        if (!document.getElementById('productSelectTemplate')) {
            const templateSelect = document.createElement('select');
            templateSelect.id = 'productSelectTemplate';
            templateSelect.className = 'form-select form-select-sm item-product d-none'; // Hidden by default
            // Options will be populated by JS
            document.body.appendChild(templateSelect);
        }
    }
    if (document.getElementById('issuesTable')) { // Only on issues page
        // Check if template already exists to avoid duplicates
        if (!document.getElementById('issueProductSelectTemplate')) {
            const templateSelect = document.createElement('select');
            templateSelect.id = 'issueProductSelectTemplate';
            templateSelect.className = 'form-select form-select-sm item-product d-none'; // Hidden by default
            // Options will be populated by JS
            document.body.appendChild(templateSelect);
        }
    }
});

// --- Form Validation Helper (from prompt sample) ---
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true; // If form doesn't exist, consider it valid or handle as needed
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    return isValid;
}

// --- Data Table Initialization Helper (from prompt sample) ---
// Placeholder for potential future use with libraries like DataTables.js
function initializeDataTable(tableId) {
    const table = document.getElementById(tableId);
    if (table) {
        // Add sorting, filtering, pagination
        // You can use libraries like DataTables.js here
        console.log(`DataTable initialization placeholder for ${tableId}`);
    }
}

// --- Modal Handling Helper (from prompt sample) ---
// This is a more generic version. Specific modals are handled by their own functions above.
function openGenericModal(modalId, data = null) {
    const modal = document.getElementById(modalId);
    if (modal && data) {
        // Populate modal with data - assumes inputs have name attributes matching data keys
        Object.keys(data).forEach(key => {
            const input = modal.querySelector(`[name="${key}"]`);
            if (input) {
                // Handle different input types if necessary (e.g., checkboxes, selects)
                if (input.type === 'checkbox') {
                     input.checked = !!data[key]; // Convert to boolean
                } else {
                     input.value = data[key];
                }
            }
            // Handle other elements like spans for displaying data
            const displayElement = modal.querySelector(`[data-display="${key}"]`);
            if (displayElement) {
                displayElement.textContent = data[key];
            }
        });
    }
    const bootstrapModal = new bootstrap.Modal(modal);
    bootstrapModal.show();
}
