// Display messages
function showMessage(msg, duration = 3000) {
    const messageDiv = document.getElementById('message');
    if (messageDiv) {
        messageDiv.innerText = msg;
        messageDiv.style.display = 'block';
        messageDiv.className = 'message'; // Reset class
        setTimeout(() => messageDiv.style.display = 'none', duration);
    }
}

// ------------------- DASHBOARD NAVIGATION -------------------
document.addEventListener('DOMContentLoaded', function () {
    initializeDashboardNavigation();
    initializeDashboardProfile();
    // initializeLogout(); // Removed to allow default link behavior
    initializeSettingsSection();
    initializeDangerZoneModals(); // Added for deactivate/delete modals
});

function initializeDashboardNavigation() {
    const navLinks = document.querySelectorAll('.dashboard-tabs .nav-link');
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

function initializeDashboardProfile() {
    const profileForm = document.getElementById('profile-form');

    if (profileForm) {
        // Load profile on page load
        async function loadProfile() {
            try {
                const res = await fetch('../controller/ProfileController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'get_profile',
                        user_id: window.user_id
                    })
                });
                const data = await res.json();

                if (data.success && data.profile) {
                    // Safely set values
                    document.getElementById('profile-phone').value = data.profile.phone || '';
                    document.getElementById('profile-address').value = data.profile.address || '';
                    document.getElementById('profile-bio').value = data.profile.bio || '';
                } else {
                    showMessage(data.message || 'Failed to load profile');
                }
            } catch (error) {
                console.error('Error loading profile:', error);
                showMessage('Error loading profile');
            }
        }

        // Update profile
        profileForm.addEventListener('submit', async e => {
            e.preventDefault();

            // Get form values
            const phone = document.getElementById('profile-phone').value.trim();
            const address = document.getElementById('profile-address').value.trim();
            const bio = document.getElementById('profile-bio').value.trim();

            // Show loading state
            const submitBtn = profileForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Updating...';
            submitBtn.disabled = true;

            try {
                const res = await fetch('../controller/ProfileController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'update_profile',
                        user_id: window.user_id,
                        phone: phone || null,
                        address: address || null,
                        bio: bio || null
                    })
                });

                const data = await res.json();

                if (data.success) {
                    showMessage('✓ ' + data.message);
                    // Reload profile to get updated data
                    setTimeout(loadProfile, 500);
                } else {
                    showMessage('✗ ' + (data.message || 'Failed to update profile'));
                }
            } catch (error) {
                console.error('Error updating profile:', error);
                showMessage('✗ Error updating profile');
            } finally {
                // Restore button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        });

        // Load profile on page load
        loadProfile();
    }
}

function initializeSettingsSection() {
    const passwordForm = document.getElementById('password-form');
    const deleteAccountBtn = document.getElementById('delete-account-btn');
    const deleteModal = document.getElementById('delete-modal');
    const confirmDelete = document.getElementById('confirm-delete');
    const cancelDelete = document.getElementById('cancel-delete');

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
}

function initializeDangerZoneModals() {
    const deleteAccountBtn = document.getElementById('delete-account-btn');
    const deleteModal = document.getElementById('delete-modal');
    const confirmDelete = document.getElementById('confirm-delete');
    const cancelDelete = document.getElementById('cancel-delete');

    const deactivateBtn = document.getElementById('deactivate-account-btn');
    const deactivateModal = document.getElementById('deactivate-modal');
    const confirmDeactivate = document.getElementById('confirm-deactivate');
    const cancelDeactivate = document.getElementById('cancel-deactivate');

    // Account Deletion
    if (deleteAccountBtn && deleteModal) {
        deleteAccountBtn.addEventListener('click', () => {
            deleteModal.style.display = 'block';
        });

        cancelDelete?.addEventListener('click', () => {
            deleteModal.style.display = 'none';
        });

        confirmDelete?.addEventListener('click', async () => {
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
                    deleteModal.style.display = 'none';
                }
            } catch (error) {
                console.error('Error deleting account:', error);
                showMessage('Error deleting account');
                deleteModal.style.display = 'none';
            }
        });

        // Close modal when clicking outside
        deleteModal?.addEventListener('click', (e) => {
            if (e.target === deleteModal) {
                deleteModal.style.display = 'none';
            }
        });
    }

    // Account Deactivation
    if (deactivateBtn && deactivateModal) {
        deactivateBtn.addEventListener('click', () => {
            deactivateModal.style.display = 'block';
        });

        cancelDeactivate?.addEventListener('click', () => {
            deactivateModal.style.display = 'none';
        });

        // Deactivate account functionality
        confirmDeactivate?.addEventListener('click', async () => {
            try {
                const res = await fetch('../controller/AuthController.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'deactivate_account',
                        user_id: window.user_id
                    })
                });

                const data = await res.json();

                if (data.success) {
                    showMessage('Account deactivated successfully. You will be logged out.');
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1500);
                } else {
                    showMessage('Error: ' + data.message);
                    deactivateModal.style.display = 'none';
                }
            } catch (error) {
                console.error('Error deactivating account:', error);
                showMessage('Error deactivating account');
                deactivateModal.style.display = 'none';
            }
        });

        // Close modal when clicking outside
        deactivateModal?.addEventListener('click', (e) => {
            if (e.target === deactivateModal) {
                deactivateModal.style.display = 'none';
            }
        });
    }
}

// function initializeLogout removed to allow default link behavior
