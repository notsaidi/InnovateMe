// ======================================================
// Utility: Display Messages
// ======================================================
function showMessage(msg, duration = 3000) {
    const messageDiv = document.getElementById('message');
    if (messageDiv) {
        messageDiv.innerText = msg;
        messageDiv.style.display = 'block';
        setTimeout(() => messageDiv.style.display = 'none', duration);
    } else {
        alert(msg); // fallback
    }
}

// ======================================================
// Initialize all when page loads
// ======================================================
document.addEventListener('DOMContentLoaded', function () {
    initializeDashboardNavigation();
    initializeEntrepriseProfile();
    initializeSettingsSection();
    initializeLogout();
});

// ======================================================
// SECTION SWITCHING (Sidebar Navigation)
// ======================================================
function initializeDashboardNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('.section');

    navLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();

            navLinks.forEach(l => l.classList.remove('active'));
            sections.forEach(s => s.classList.remove('active'));

            this.classList.add('active');
            const sectionId = this.getAttribute('data-section') + '-section';
            document.getElementById(sectionId).classList.add('active');
        });
    });
}

// ======================================================
// ENTREPRISE PROFILE - Load + Update Company Info
// ======================================================
function initializeEntrepriseProfile() {
    const companyForm = document.getElementById('entreprise-form');

    if (!companyForm) return;

    // ---------------- Load Company Info ----------------
    async function loadCompany() {
        try {
            const res = await fetch('../controller/EntrepriseController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_company' })
            });

            const data = await res.json();

            if (data.success) {
                document.getElementById('company-name').value = data.company.company_name || '';
                document.getElementById('company-industry').value = data.company.industry || '';
                document.getElementById('company-address').value = data.company.address || '';
                document.getElementById('company-description').value = data.company.description || '';
                document.getElementById('company-phone').value = data.company.phone || '';
            } else {
                showMessage(data.message);
            }
        } catch (error) {
            console.error('Error loading company info:', error);
            showMessage('Error loading entreprise info');
        }
    }

    // ---------------- Update Company Info ----------------
    companyForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const payload = {
            action: 'update_company',
            company_name: document.getElementById('company-name').value,
            industry: document.getElementById('company-industry').value,
            address: document.getElementById('company-address').value,
            description: document.getElementById('company-description').value,
            phone: document.getElementById('company-phone').value
        };

        try {
            const res = await fetch('../controller/EntrepriseController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            showMessage(data.message);

            if (data.success) loadCompany();
        } catch (error) {
            console.error('Error updating company:', error);
            showMessage('Error updating company info');
        }
    });

    loadCompany();
}

// ======================================================
// SETTINGS SECTION (Change password + Delete account)
// ======================================================
function initializeSettingsSection() {
    const passwordForm = document.getElementById('password-form');

    // Delete account elements
    const deleteAccountBtn = document.getElementById('delete-account-btn');
    const deleteAccountModal = document.getElementById('delete-account-modal');
    const confirmAccountDelete = document.getElementById('confirm-account-delete');
    const cancelAccountDelete = document.getElementById('cancel-account-delete');

    // ---------- Change password ----------
    if (passwordForm) {
        passwordForm.addEventListener('submit', async function (e) {
            e.preventDefault();

            const currentPassword = document.getElementById('current-password').value;
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;

            if (newPassword !== confirmPassword) {
                showMessage('New passwords do not match');
                return;
            }

            try {
                const res = await fetch('../controller/AuthController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'change_password',
                        current_password: currentPassword,
                        new_password: newPassword
                    })
                });

                const data = await res.json();
                showMessage(data.message);

                if (data.success) passwordForm.reset();

            } catch (error) {
                console.error('Password error:', error);
                showMessage('Error changing password');
            }
        });
    }

    // ---------- Delete account ----------
    if (deleteAccountBtn && deleteAccountModal && confirmAccountDelete && cancelAccountDelete) {
        deleteAccountBtn.addEventListener('click', () => {
            deleteAccountModal.style.display = 'block';
        });

        cancelAccountDelete.addEventListener('click', () => {
            deleteAccountModal.style.display = 'none';
        });

        confirmAccountDelete.addEventListener('click', async () => {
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
                    deleteAccountModal.style.display = 'none';
                }
            } catch (error) {
                console.error('Error deleting account:', error);
                showMessage('Error deleting account');
                deleteAccountModal.style.display = 'none';
            }
        });

        // Close modal when clicking outside
        deleteAccountModal.addEventListener('click', (e) => {
            if (e.target === deleteAccountModal) {
                deleteAccountModal.style.display = 'none';
            }
        });
    }
}

// ======================================================
// LOGOUT
// ======================================================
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
