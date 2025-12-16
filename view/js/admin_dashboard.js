// Admin Dashboard JavaScript
let currentEditUserId = null;

// Display messages
function showMessage(msg, duration = 3000) {
    // Create message element if it doesn't exist
    let messageDiv = document.getElementById('message');
    if (!messageDiv) {
        messageDiv = document.createElement('div');
        messageDiv.id = 'message';
        messageDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            z-index: 1000;
            display: none;
        `;
        document.body.appendChild(messageDiv);
    }

    messageDiv.innerText = msg;
    messageDiv.style.display = 'block';
    messageDiv.style.backgroundColor = msg.includes('success') ? '#28a745' : '#dc3545';

    setTimeout(() => {
        messageDiv.style.display = 'none';
    }, duration);
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', function () {
    initializeNavigation();
    initializeUserManagement();
    initializeProfileSection();
    initializeSettingsSection();
    initializeLogout();
    loadUsers();
});

// ------------------- NAVIGATION -------------------
function initializeNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('.section');

    navLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();

            // Remove active class from all links and sections
            navLinks.forEach(l => l.classList.remove('active'));
            sections.forEach(s => s.classList.remove('active'));

            // Add active class to clicked link
            this.classList.add('active');

            // Show corresponding section
            const sectionId = this.getAttribute('data-section') + '-section';
            const targetSection = document.getElementById(sectionId);

            if (targetSection) {
                targetSection.classList.add('active');
            }
        });
    });
}

// ------------------- USER MANAGEMENT -------------------
function initializeUserManagement() {
    const addUserBtn = document.getElementById('add-user-btn');
    const userModal = document.getElementById('user-modal');
    const userForm = document.getElementById('user-form');
    const cancelUserBtn = document.getElementById('cancel-user');

    // Add User Button
    addUserBtn?.addEventListener('click', function () {
        openUserModal();
    });

    // User Modal handlers
    cancelUserBtn?.addEventListener('click', function () {
        userModal.style.display = 'none';
    });

    // User Form submission
    userForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        saveUser();
    });

    // Close modal when clicking outside
    userModal?.addEventListener('click', function (e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });
}

function openUserModal(user = null) {
    const modal = document.getElementById('user-modal');
    const modalTitle = document.getElementById('user-modal-title');
    const userForm = document.getElementById('user-form');
    const passwordField = document.getElementById('user-password');
    const passwordHelp = document.getElementById('password-help');

    if (user) {
        // Edit mode
        modalTitle.textContent = 'Edit User';
        document.getElementById('edit-user-id').value = user.id;
        document.getElementById('user-name').value = user.name;
        document.getElementById('user-email').value = user.email;
        document.getElementById('user-role').value = user.role;

        // For edit mode, password is optional
        passwordField.required = false;
        passwordHelp.style.display = 'block';
        currentEditUserId = user.id;
    } else {
        // Add mode
        modalTitle.textContent = 'Add New User';
        userForm.reset();
        document.getElementById('edit-user-id').value = '';

        // For add mode, password is required
        passwordField.required = true;
        passwordHelp.style.display = 'none';
        currentEditUserId = null;
    }

    modal.style.display = 'block';
}

function saveUser() {
    const formData = new FormData(document.getElementById('user-form'));
    const userData = {
        action: currentEditUserId ? 'update_user' : 'add_user',
        user_id: currentEditUserId || '',
        name: formData.get('name'),
        email: formData.get('email'),
        role: formData.get('role')
    };

    // Only include password if provided (for edit) or always for add
    const password = formData.get('password');
    if (password || !currentEditUserId) {
        userData.password = password;
    }

    fetch('../controller/AdminController.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(userData)
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(`User ${currentEditUserId ? 'updated' : 'added'} successfully`);
                document.getElementById('user-modal').style.display = 'none';
                loadUsers(); // Reload the users list
            } else {
                showMessage('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Error saving user');
        });
}

function loadUsers() {
    fetch('../controller/AdminController.php?action=get_all_users')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayUsers(data.users);
            } else {
                showMessage('Error loading users: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Error loading users');
        });
}

function displayUsers(users) {
    const tbody = document.getElementById('users-table-body');
    const totalUsers = document.getElementById('total-users');

    if (!tbody) return;

    totalUsers.textContent = users.length;
    tbody.innerHTML = '';

    users.forEach(user => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${user.id}</td>
            <td>${escapeHtml(user.name)}</td>
            <td>${escapeHtml(user.email)}</td>
            <td class="role-${user.role}">${user.role}</td>
            <td>${new Date(user.created_at).toLocaleString()}</td>
            <td>
                ${user.id != window.user_id ?
                `<button class="btn-primary" onclick="openUserModal(${escapeHtml(JSON.stringify(user))})">Edit</button>` :
                '<em>Current User</em>'
            }
            </td>
        `;
        tbody.appendChild(row);
    });
}

// ------------------- PROFILE SECTION -------------------
function initializeProfileSection() {
    const profileForm = document.getElementById('profile-form');

    if (profileForm) {
        // Load profile on page load
        loadProfile();

        // Update profile
        profileForm.addEventListener('submit', async e => {
            e.preventDefault();
            const phone = document.getElementById('profile-phone').value;
            const address = document.getElementById('profile-address').value;
            const bio = document.getElementById('profile-bio').value;

            try {
                const res = await fetch('../controller/ProfileController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'update_profile',
                        user_id: window.user_id,
                        phone,
                        address,
                        bio
                    })
                });
                const data = await res.json();
                showMessage(data.message);
            } catch (error) {
                console.error('Error updating profile:', error);
                showMessage('Error updating profile');
            }
        });
    }
}

async function loadProfile() {
    try {
        const res = await fetch('../controller/ProfileController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_profile', user_id: window.user_id })
        });
        const data = await res.json();
        if (data.success && document.getElementById('profile-phone')) {
            document.getElementById('profile-phone').value = data.profile.phone || '';
            document.getElementById('profile-address').value = data.profile.address || '';
            document.getElementById('profile-bio').value = data.profile.bio || '';
        }
    } catch (error) {
        console.error('Error loading profile:', error);
    }
}

// ------------------- SETTINGS SECTION -------------------
function initializeSettingsSection() {
    const passwordForm = document.getElementById('password-form');
    const deleteAccountBtn = document.getElementById('delete-account-btn');
    const deleteAccountModal = document.getElementById('delete-account-modal');
    const confirmAccountDelete = document.getElementById('confirm-account-delete');
    const cancelAccountDelete = document.getElementById('cancel-account-delete');

    // Password Change
    if (passwordForm) {
        passwordForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const currentPassword = document.getElementById('current-password').value;
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;

            // Basic validation
            if (newPassword !== confirmPassword) {
                showMessage('New passwords do not match!', 3000);
                return;
            }

            if (newPassword.length < 6) {
                showMessage('New password must be at least 6 characters long!', 3000);
                return;
            }

            try {
                const res = await fetch('../controller/AuthController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'change_password',
                        user_id: window.user_id,
                        current_password: currentPassword,
                        new_password: newPassword
                    })
                });

                const data = await res.json();
                showMessage(data.message);

                if (data.success) {
                    // Clear the form
                    passwordForm.reset();
                }
            } catch (error) {
                console.error('Error changing password:', error);
                showMessage('Error changing password');
            }
        });
    }

    // Account Deletion
    if (deleteAccountBtn) {
        deleteAccountBtn.addEventListener('click', () => {
            if (deleteAccountModal) {
                deleteAccountModal.style.display = 'block';
            }
        });

        cancelAccountDelete?.addEventListener('click', () => {
            if (deleteAccountModal) {
                deleteAccountModal.style.display = 'none';
            }
        });

        confirmAccountDelete?.addEventListener('click', async () => {
            try {
                const res = await fetch('../controller/AuthController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'delete_account',
                        user_id: window.user_id
                    })
                });

                const data = await res.json();
                showMessage(data.message);

                if (data.success) {
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1500);
                } else {
                    if (deleteAccountModal) {
                        deleteAccountModal.style.display = 'none';
                    }
                }
            } catch (error) {
                console.error('Error deleting account:', error);
                showMessage('Error deleting account');
                if (deleteAccountModal) {
                    deleteAccountModal.style.display = 'none';
                }
            }
        });

        // Close modal when clicking outside
        deleteAccountModal?.addEventListener('click', (e) => {
            if (e.target === deleteAccountModal) {
                deleteAccountModal.style.display = 'none';
            }
        });
    }
}

function initializeLogout() {
    const logoutBtn = document.getElementById('logout-btn');

    if (logoutBtn) {
        logoutBtn.addEventListener('click', async (e) => {
            e.preventDefault();

            try {
                const res = await fetch('../controller/AuthController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'logout' })
                });

                const data = await res.json();

                if (data.success) {
                    // Direct redirect without alert
                    window.location.href = 'index.php';
                } else {
                    // Only show message if logout failed
                    console.error('Logout failed:', data.message);
                    showMessage('Logout failed: ' + data.message);
                }
            } catch (error) {
                console.error('Logout error:', error);
                // Show error message using your existing showMessage function
                showMessage('Error during logout');
            }
        });
    }
}

// Utility function
function escapeHtml(unsafe) {
    if (typeof unsafe !== 'string') return unsafe;
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}