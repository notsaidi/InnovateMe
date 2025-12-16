<?php
session_start();
include "../config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];
include "adminHeader.php";
?>

<div class="admin-wrapper" style="padding-top:10px;">

    <!-- Navigation Grid -->
    <h2 class="section-title" style="margin-bottom:20px;">Quick Actions</h2>
    <div class="stats-grid"
        style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:20px; margin-bottom: 30px;">
        <a href="../controller/adminControllerd.php?action=profile" class="stat-card"
            style="text-decoration:none; flex-direction:column; align-items:center; height:120px; justify-content:center; text-align:center;">
            <div class="stat-icon-box"
                style="margin-bottom:10px; width:50px; height:50px; font-size:1.8rem; background:#f1f2f6; color:#57606f;">
                👤</div>
            <h3 style="font-size:1.1rem; color:var(--dark); margin:0;">Profile</h3>
        </a>

        <a href="../controller/adminControllerd.php?action=settings" class="stat-card"
            style="text-decoration:none; flex-direction:column; align-items:center; height:120px; justify-content:center; text-align:center;">
            <div class="stat-icon-box"
                style="margin-bottom:10px; width:50px; height:50px; font-size:1.8rem; background:#f1f2f6; color:#57606f;">
                ⚙️</div>
            <h3 style="font-size:1.1rem; color:var(--dark); margin:0;">Settings</h3>
        </a>
    </div>

    <!-- Tab Navigation -->
    <div style="margin-bottom: 20px;">
        <button id="btn-show-users" class="btn btn-primary" style="margin-right:10px;">Active Users</button>
        <button id="btn-show-deactivated" class="btn btn-secondary">Deactivated Users</button>
    </div>

    <div id="content-area">

        <!-- USERS SECTION -->
        <section id="users-section" class="section active">
            <h2 class="section-title"
                style="font-size:1.8rem; margin-bottom:20px; border-top: 1px solid #eee; padding-top: 20px;">User
                Management</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3 id="total-users">0</h3>
                        <p>Total Active Users</p>
                    </div>
                    <div class="stat-icon-box bg-blue">👥</div>
                </div>
                <!-- Action Button inside a card for consistency -->
                <div class="stat-card" style="justify-content: center; cursor: pointer;" id="add-user-btn">
                    <div
                        style="display: flex; align-items: center; gap: 10px; color: var(--primary); font-weight: 600;">
                        <i class="fas fa-plus-circle" style="font-size: 24px;"></i>
                        <span>Add New User</span>
                    </div>
                </div>
            </div>

            <div class="table-card">
                <div class="section-title">Active Users List</div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>
        </section>

        <!-- DEACTIVATED USERS SECTION -->
        <section id="deactivated-section" class="section" style="display:none;"> <!-- Ensure hidden by default -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3 id="total-deactivated">0</h3>
                        <p>Total Deactivated Users</p>
                    </div>
                    <div class="stat-icon-box bg-orange">🚫</div>
                </div>
            </div>

            <div class="table-card">
                <div class="section-title">Deactivated Users List</div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Reason</th>
                            <th>Deactivated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="deactivated-table-body">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- MODALS are preserved below (user-modal, reactivate-modal, delete-account-modal[keep for now?]) -->
<!-- Removing delete-account-modal since settings are gone? Yes. -->

<div id="user-modal" class="modal">
    <div class="modal-content">
        <h3 id="user-modal-title">Add New User</h3>
        <form id="user-form">
            <input type="hidden" id="edit-user-id" name="user_id" value="">
            <div class="form-group">
                <label for="user-name">Name</label>
                <input type="text" id="user-name" name="name" required>
            </div>
            <div class="form-group">
                <label for="user-email">Email</label>
                <input type="email" id="user-email" name="email" required>
            </div>
            <div class="form-group">
                <label for="user-password">Password</label>
                <input type="password" id="user-password" name="password">
                <small id="password-help" style="display:none; color:#888;">Leave blank to keep current</small>
            </div>
            <div class="form-group">
                <label for="user-role">Role</label>
                <select id="user-role" name="role" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                    <option value="entreprise">Entreprise</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" id="cancel-user" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary">Save User</button>
            </div>
        </form>
    </div>
</div>

<div id="reactivate-modal" class="modal">
    <div class="modal-content">
        <h3>Reactivate User Account</h3>
        <p>Are you sure you want to reactivate this user account?</p>
        <p><strong>User:</strong> <span id="reactivate-user-name"></span></p>
        <p><strong>Email:</strong> <span id="reactivate-user-email"></span></p>
        <div class="modal-actions">
            <button type="button" id="cancel-reactivate" class="btn btn-secondary">Cancel</button>
            <button type="button" id="confirm-reactivate" class="btn btn-success">Reactivate</button>
        </div>
    </div>
</div>

<script>
    window.user_id = <?= json_encode($user_id) ?>;
    window.user_name = <?= json_encode($user_name) ?>;
    window.user_role = <?= json_encode($user_role) ?>;
</script>
<script>
    // Admin Dashboard JavaScript
    let currentEditUserId = null;
    let currentReactivateUserId = null;
    let currentReactivateUserEmail = null;

    document.addEventListener('DOMContentLoaded', function () {
        initializeUserManagement();
        initializeDeactivatedSection();
        // initializeLogout(); // Removed as header handles logout usually? 
        // Wait, Header has logout link? 
        // Header (Step 147) has: <li><a href="../controller/adminControllerd.php?action=logout"><span class="icon">🚪</span> <span>Logout</span></a></li>
        // So we don't need JS logout unless we want to intercept. The header link is better.

        loadUsers();
        loadDeactivatedUsers();

        // Tabs Logic
        const btnUsers = document.getElementById('btn-show-users');
        const btnDeactivated = document.getElementById('btn-show-deactivated');
        const sectionUsers = document.getElementById('users-section');
        const sectionDeactivated = document.getElementById('deactivated-section');

        btnUsers.addEventListener('click', () => {
            sectionUsers.style.display = 'block';
            sectionDeactivated.style.display = 'none';
            btnUsers.classList.add('btn-primary');
            btnUsers.classList.remove('btn-secondary');
            btnDeactivated.classList.add('btn-secondary');
            btnDeactivated.classList.remove('btn-primary');
            loadUsers();
        });

        btnDeactivated.addEventListener('click', () => {
            sectionUsers.style.display = 'none';
            sectionDeactivated.style.display = 'block';
            btnDeactivated.classList.add('btn-primary');
            btnDeactivated.classList.remove('btn-secondary');
            btnUsers.classList.add('btn-secondary');
            btnUsers.classList.remove('btn-primary');
            loadDeactivatedUsers();
        });
    });

    function showMessage(msg) {
        alert(msg);
    }

    // ------------------- USER MANAGEMENT -------------------
    function initializeUserManagement() {
        const addUserBtn = document.getElementById('add-user-btn');
        const userModal = document.getElementById('user-modal');
        const userForm = document.getElementById('user-form');
        const cancelUserBtn = document.getElementById('cancel-user');

        if (addUserBtn) addUserBtn.addEventListener('click', () => openUserModal());
        if (cancelUserBtn) cancelUserBtn.addEventListener('click', () => userModal.style.display = 'none');

        if (userForm) userForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            await saveUser();
        });

        window.addEventListener('click', (e) => {
            if (e.target === userModal) userModal.style.display = 'none';
        });
    }

    function openUserModal(user = null) {
        const modal = document.getElementById('user-modal');
        const title = document.getElementById('user-modal-title');
        const passwordHelp = document.getElementById('password-help');
        document.getElementById('user-form').reset();

        if (user) {
            title.textContent = 'Edit User';
            document.getElementById('edit-user-id').value = user.id;
            document.getElementById('user-name').value = user.name;
            document.getElementById('user-email').value = user.email;
            document.getElementById('user-role').value = user.role;
            document.getElementById('user-password').required = false;
            passwordHelp.style.display = 'block';
            currentEditUserId = user.id;
        } else {
            title.textContent = 'Add New User';
            document.getElementById('edit-user-id').value = '';
            document.getElementById('user-password').required = true;
            passwordHelp.style.display = 'none';
            currentEditUserId = null;
        }
        modal.style.display = 'flex';
    }

    async function saveUser() {
        const formData = new FormData(document.getElementById('user-form'));
        const userData = {
            action: currentEditUserId ? 'update_user' : 'add_user',
            user_id: currentEditUserId || '',
            name: formData.get('name'),
            email: formData.get('email'),
            role: formData.get('role'),
            password: formData.get('password')
        };

        try {
            // NOTE: Adjusted path if needed, assuming AdminController.php is in controller/
            const response = await fetch('../controller/AdminController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(userData)
            });
            const data = await response.json();

            if (data.success) {
                document.getElementById('user-modal').style.display = 'none';
                loadUsers();
            } else {
                alert('Error: ' + data.message);
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred.');
        }
    }

    async function loadUsers() {
        try {
            const response = await fetch('../controller/AdminController.php?action=get_all_users');
            const data = await response.json();
            if (data.success) {
                displayUsers(data.users);
            }
        } catch (error) {
            console.error(error);
        }
    }

    function displayUsers(users) {
        const tbody = document.getElementById('users-table-body');
        const totalEl = document.getElementById('total-users');
        if (totalEl) totalEl.textContent = users.length;
        if (tbody) {
            tbody.innerHTML = '';
            users.forEach(user => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${user.id}</td>
                    <td>${escapeHtml(user.name)}</td>
                    <td>${escapeHtml(user.email)}</td>
                    <td><span class="role-${user.role}">${user.role}</span></td>
                    <td>${new Date(user.created_at).toLocaleDateString()}</td>
                    <td class="action-links">
                        ${user.id != window.user_id ?
                        `<button class="btn btn-edit" onclick='openUserModal(${JSON.stringify(user)})'><i class="fas fa-edit"></i> Edit</button>` :
                        '<span>Current User</span>'
                    }
                    </td>
                `;
                tbody.appendChild(row);
            });
        }
    }

    // ------------------- DEACTIVATED USERS -------------------
    function initializeDeactivatedSection() {
        const modal = document.getElementById('reactivate-modal');
        const confirmBtn = document.getElementById('confirm-reactivate');
        const cancelBtn = document.getElementById('cancel-reactivate');

        if (cancelBtn) cancelBtn.addEventListener('click', () => modal.style.display = 'none');
        window.addEventListener('click', (e) => { if (e.target === modal) modal.style.display = 'none'; });

        if (confirmBtn) confirmBtn.addEventListener('click', async () => {
            if (!currentReactivateUserEmail) return;
            try {
                const response = await fetch('../controller/AuthController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'reactivate_user', email: currentReactivateUserEmail })
                });
                const data = await response.json();
                if (data.success) {
                    modal.style.display = 'none';
                    loadDeactivatedUsers();
                } else {
                    alert(data.message);
                }
            } catch (error) { console.error(error); }
        });
    }

    function openReactivateModal(user) {
        currentReactivateUserId = user.id;
        currentReactivateUserEmail = user.email;
        document.getElementById('reactivate-user-name').textContent = user.name;
        document.getElementById('reactivate-user-email').textContent = user.email;
        document.getElementById('reactivate-modal').style.display = 'flex';
    }

    async function loadDeactivatedUsers() {
        try {
            const response = await fetch('../controller/AdminController.php?action=get_deactivated_users');
            const data = await response.json();
            if (data.success) {
                const tbody = document.getElementById('deactivated-table-body');
                const totalEl = document.getElementById('total-deactivated');
                if (totalEl) totalEl.textContent = data.users.length;
                if (tbody) {
                    tbody.innerHTML = '';
                    data.users.forEach(user => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${user.id || user.user_id}</td>
                            <td>${escapeHtml(user.name)}</td>
                            <td>${escapeHtml(user.email)}</td>
                            <td><span class="role-${user.role}">${user.role}</span></td>
                            <td>${escapeHtml(user.reason || '-')}</td>
                            <td>${new Date(user.deactivated_at).toLocaleDateString()}</td>
                            <td class="action-links">
                                <button class="btn btn-success" onclick='openReactivateModal(${JSON.stringify(user)})'>Reactivate</button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                }
            }
        } catch (error) { console.error(error); }
    }

    function escapeHtml(text) {
        if (text == null) return '';
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
</script>
</body>

</html>