<?php
// admin/settings.php
require_once '../config/session.php';
require_once '../includes/functions.php';
requireLogin();
requireRole('admin');

$pageTitle = 'System Settings';
include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/navbar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">System Settings</h1>
            </div>

            <div class="card">
                <div class="card-header">Configure System Settings</div>
                <div class="card-body">
                    <form id="settingsForm">
                        <div class="mb-3">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="company_name" name="settings[company_name][value]" placeholder="Your Company Name">
                            <input type="hidden" name="settings[company_name][key]" value="company_name">
                            <input type="hidden" name="settings[company_name][type]" value="string">
                            <input type="hidden" name="settings[company_name][description]" value="The name of your company">
                        </div>
                        <div class="mb-3">
                            <label for="default_reorder_level" class="form-label">Default Reorder Level</label>
                            <input type="number" class="form-control" id="default_reorder_level" name="settings[default_reorder_level][value]" placeholder="10" min="0">
                            <input type="hidden" name="settings[default_reorder_level][key]" value="default_reorder_level">
                            <input type="hidden" name="settings[default_reorder_level][type]" value="number">
                            <input type="hidden" name="settings[default_reorder_level][description]" value="Default minimum stock level to trigger reorder alert">
                        </div>
                        <div class="mb-3">
                            <label for="default_storage_location" class="form-label">Default Storage Location</label>
                            <input type="text" class="form-control" id="default_storage_location" name="settings[default_storage_location][value]" placeholder="Main Warehouse">
                            <input type="hidden" name="settings[default_storage_location][key]" value="default_storage_location">
                            <input type="hidden" name="settings[default_storage_location][type]" value="string">
                            <input type="hidden" name="settings[default_storage_location][description]" value="Default location for new inventory items">
                        </div>
                        <div class="mb-3">
                            <label for="timezone" class="form-label">System Timezone</label>
                            <select class="form-select" id="timezone" name="settings[timezone][value]">
                                <option value="UTC">UTC</option>
                                <option value="America/New_York">Eastern Time (US & Canada)</option>
                                <option value="Europe/London">London</option>
                                <option value="Asia/Kolkata">Kolkata</option>
                                <!-- Add more timezones as needed -->
                            </select>
                            <input type="hidden" name="settings[timezone][key]" value="timezone">
                            <input type="hidden" name="settings[timezone][type]" value="string">
                            <input type="hidden" name="settings[timezone][description]" value="Default timezone for the system">
                        </div>
                         <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>
                    <div id="settingsMessage" class="mt-3"></div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('settingsForm')) {
        loadSettings();
        document.getElementById('settingsForm').addEventListener('submit', saveSettings);
    }
});

function loadSettings() {
    fetch('/inventory-management/admin/api/settings.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                data.data.forEach(setting => {
                    const input = document.querySelector(`input[name="settings[${setting.setting_key}][value]"]`) ||
                                  document.querySelector(`select[name="settings[${setting.setting_key}][value]"]`);
                    if (input) {
                        // Handle different input types if necessary
                        if (input.type === 'checkbox') {
                            input.checked = setting.setting_value === '1' || setting.setting_value === 'true';
                        } else {
                            input.value = setting.setting_value;
                        }
                    }
                });
            } else {
                console.error('Error loading settings:', data.message);
                 document.getElementById('settingsMessage').innerHTML = `<div class="alert alert-danger">Error loading settings: ${data.message}</div>`;
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            document.getElementById('settingsMessage').innerHTML = '<div class="alert alert-danger">Failed to load settings.</div>';
        });
}

function saveSettings(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    // Convert FormData to a structured object
    const data = { settings: [] };
    for (const [keyPath, value] of formData.entries()) {
        // keyPath is like "settings[company_name][value]"
        const match = keyPath.match(/settings\[([^\]]+)\]\[(value|key|type|description)\]/);
        if (match) {
            const settingKey = match[1];
            const prop = match[2];
            let setting = data.settings.find(s => s.key === settingKey);
            if (!setting) {
                setting = { key: settingKey };
                data.settings.push(setting);
            }
            setting[prop] = value;
        }
    }

    fetch('/inventory-management/admin/api/settings.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(responseData => {
        if (responseData.success) {
            document.getElementById('settingsMessage').innerHTML = '<div class="alert alert-success">' + responseData.message + '</div>';
        } else {
            document.getElementById('settingsMessage').innerHTML = '<div class="alert alert-danger">' + responseData.message + '</div>';
        }
    })
    .catch(error => {
        console.error('Save error:', error);
        document.getElementById('settingsMessage').innerHTML = '<div class="alert alert-danger">An error occurred while saving settings.</div>';
    });
}
</script>

<?php include '../includes/footer.php'; ?>