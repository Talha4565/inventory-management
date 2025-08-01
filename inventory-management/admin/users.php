<?php
// admin/users.php
require_once '../config/session.php';
require_once '../includes/functions.php';
requireLogin();
requireRole('admin'); // Only admins can access this page

$pageSpecificCSS = ''; // Add if you create a specific CSS file later
include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/navbar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">User Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#userModal" onclick="openUserModal('create')">
                        <span data-feather="plus"></span> Add New User
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-sm" id="usersTable">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Username</th>
                            <th scope="col">Roles</th>
                            <th scope="col">Created On</th>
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

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="userForm">
        <div class="modal-header">
          <h5 class="modal-title" id="userModalLabel">Add New User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="u_id" name="u_id">
            <div class="mb-3">
                <label for="u_name" class="form-label">Username *</label>
                <input type="text" class="form-control" id="u_name" name="u_name" required>
            </div>
            <div class="mb-3">
                <label for="u_password" class="form-label">
                    Password * 
                    <span id="passwordHelpBlock" class="form-text">(Required for new users. For existing users, leave blank to keep current password.)</span>
                </label>
                <input type="password" class="form-control" id="u_password" name="u_password">
            </div>
            <div class="mb-3">
                <label class="form-label">Roles</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="roles[]" value="admin" id="role_admin">
                    <label class="form-check-label" for="role_admin">Admin</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="roles[]" value="purchaser" id="role_purchaser">
                    <label class="form-check-label" for="role_purchaser">Purchaser</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="roles[]" value="issuer" id="role_issuer">
                    <label class="form-check-label" for="role_issuer">Issuer</label>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    // app.js (or a separate admin.js) will handle the logic for this page
    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('usersTable')) { // Only run on users page
             loadUsers();
             setupUserForm();
        }
    });
</script>

<?php include '../includes/footer.php'; ?>