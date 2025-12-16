<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: indexe.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'headerd.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="templatemo-graph-pagee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Modal overlay */
        .dashboard-main {
            padding-top: 100px !important;
        }

        .modal {
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 14, 39, 0.95);
            /* Increased opacity */
            backdrop-filter: blur(10px);
            display: none;
            /* none by default */
            align-items: center;
            justify-content: center;
            /* Horizontally center */
            z-index: 1000;
            animation: fadeIn 0.3s ease-out;
            position: fixed;
            /* Fixed positioning */
        }

        /* Modal box */
        .modal-content {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
            padding: 40px;
            max-width: 500px;
            width: 90%;
            box-shadow: var(--shadow-global);
            animation: slideUp 0.3s ease-out;
            text-align: left;
            /* Left aligned for better readability */
            backdrop-filter: blur(20px);
            /* Added glass effect */
            background: rgba(26, 31, 58, 0.95);
            /* More solid background for better contrast */
        }

        .modal-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .modal-header h3 {
            font-size: 24px;
            /* Larger font size */
            margin: 0;
            color: #ffffff;
            /* Pure white for better visibility */
            text-align: center;
            font-weight: 600;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .modal-body {
            padding: 10px 0;
            margin-bottom: 25px;
        }

        .modal-body p {
            color: #e2e8f0;
            /* Lighter color for better contrast */
            margin: 15px 0;
            /* More spacing */
            line-height: 1.6;
            /* Better line height */
            font-size: 16px;
            /* Slightly larger font */
        }

        .modal-body p strong {
            color: #ff6b6b;
            /* Accent color for strong text */
            font-weight: 600;
        }

        .modal-body ul {
            margin: 20px 0 20px 25px;
            /* More spacing */
            color: #cbd5e0;
            /* Lighter color for lists */
            list-style-type: disc;
        }

        .modal-body li {
            margin-bottom: 10px;
            /* More spacing between list items */
            font-size: 15px;
            line-height: 1.5;
            color: #cbd5e0;
            /* Ensure list items are visible */
        }

        .modal-body li::marker {
            color: #00ffcc;
            /* Accent color for bullet points */
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            /* More spacing between buttons */
            margin-top: 30px;
        }

        /* Secondary button (for cancel) - IMPROVED VISIBILITY */
        .btn-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            /* Pure white text */
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 12px 24px;
            /* Larger padding */
            border-radius: 8px;
            /* Larger border radius */
            cursor: pointer;
            font-size: 14px;
            /* Larger font */
            font-weight: 500;
            transition: all 0.3s ease;
            min-width: 120px;
            /* Minimum width for consistency */
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.15);
        }

        /* Warning button (for deactivate) - IMPROVED VISIBILITY */
        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #ff9800);
            /* Brighter gradient */
            color: #212529;
            /* Dark text for contrast */
            border: none;
            padding: 12px 24px;
            /* Larger padding */
            border-radius: 8px;
            /* Larger border radius */
            cursor: pointer;
            font-size: 14px;
            /* Larger font */
            font-weight: 600;
            /* Bolder font */
            transition: all 0.3s ease;
            min-width: 120px;
            /* Minimum width for consistency */
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #ff9800, #f57c00);
            /* Darker on hover */
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 152, 0, 0.5);
        }

        /* Danger button - IMPROVED VISIBILITY */
        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b, #ff4757);
            /* Brighter gradient */
            color: white;
            border: none;
            padding: 12px 24px;
            /* Larger padding */
            border-radius: 8px;
            /* Larger border radius */
            cursor: pointer;
            font-size: 14px;
            /* Larger font */
            font-weight: 600;
            /* Bolder font */
            transition: all 0.3s ease;
            min-width: 120px;
            /* Minimum width for consistency */
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #ff4757, #ff3838);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 71, 87, 0.5);
        }

        /* Danger zone info box in modal */
        .danger-zone-info {
            background: rgba(255, 107, 107, 0.1);
            border-left: 4px solid #ff6b6b;
            padding: 20px;
            margin: 20px 0;
            border-radius: 6px;
        }

        .danger-zone-info p {
            color: #e2e8f0 !important;
            /* Force light color */
            margin-bottom: 15px;
        }

        /* Modal actions - ensure buttons are visible */
        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .modal-content {
                padding: 30px 25px;
                width: 95%;
            }

            .modal-header h3 {
                font-size: 20px;
            }

            .modal-body p {
                font-size: 15px;
            }

            .modal-body li {
                font-size: 14px;
            }

            .btn-secondary,
            .btn-warning,
            .btn-danger {
                padding: 10px 20px;
                font-size: 13px;
                min-width: 100px;
            }

            .modal-footer,
            .modal-actions {
                flex-direction: column;
                gap: 10px;
            }
        }

        /* External link styling (same as nav-link but without JS interception) */
        .external-link {
            display: flex;
            align-items: center;
            padding: 16px 30px;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            font-weight: 500;
            ;
        }

        .external-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #00ffcc;
            transform: translateX(5px);
        }

        /* Icon spacing in sidebar */
        .sidebar nav a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        /* NEW Tabs Styling */
        .dashboard-tabs-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            animation: fadeIn 0.5s ease-out;
            padding: 0 10px;
        }

        .dashboard-tabs {
            display: flex;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 6px;
            border-radius: 50px;
            list-style: none;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dashboard-tabs .nav-link {
            padding: 12px 30px;
            border-radius: 40px;
            color: #a0a0a0;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        .dashboard-tabs .nav-link i {
            font-size: 1.1em;
        }

        .dashboard-tabs .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .dashboard-tabs .nav-link.active {
            background: linear-gradient(135deg, #00ffcc 0%, #00ccff 100%);
            color: #0a0e27;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(0, 255, 204, 0.3);
        }
    </style>
</head>

<body>

    <div class="dashboard-container">
        <main class="dashboard-main">
            <div class="content">
                <!-- Tab Navigation -->
                <!-- Tab Navigation & User Info -->
                <div class="dashboard-tabs-container">
                    <!-- Spacer to center the tabs perfectly (mimics the width of user-info) -->
                    <div style="flex: 1;"></div>

                    <ul class="dashboard-tabs">
                        <li><a href="#" class="nav-link active" data-section="profile"><i
                                    class="fas fa-user-circle"></i> Profile</a></li>
                        <li><a href="#" class="nav-link" data-section="settings"><i class="fas fa-cog"></i> Settings</a>
                        </li>
                    </ul>

                    <div class="user-info" style="flex: 1; justify-content: flex-end;">
                        <span id="user-name"
                            style="margin-right: 15px; color: var(--text-accent); font-weight: 600;"><?= htmlspecialchars($user_name) ?></span>
                        <a href="../controller/AuthController.php?action=logout" id="logout-btn"
                            class="btn btn-secondary"
                            style="width: auto; padding: 8px 16px; min-width: auto; font-size: 0.9em;">Logout</a>
                    </div>
                </div>

                <section id="profile-section" class="section active">
                    <h2>Profile Management</h2>
                    <form id="profile-form">
                        <div class="form-group">
                            <label for="profile-phone">Phone</label>
                            <input type="tel" id="profile-phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="profile-address">Address</label>
                            <textarea id="profile-address" name="address"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="profile-bio">Bio</label>
                            <textarea id="profile-bio" name="bio"></textarea>
                        </div>
                        <button type="submit" class="btn">Update Profile</button>
                    </form>
                </section>

                <section id="settings-section" class="section">
                    <h2>Account Settings</h2>

                    <!-- Password Change Form -->
                    <div class="settings-card">
                        <h3>Change Password</h3>
                        <form id="password-form">
                            <div class="form-group">
                                <label for="current-password">Current Password</label>
                                <input type="password" id="current-password" name="current_password" required>
                            </div>
                            <div class="form-group">
                                <label for="new-password">New Password</label>
                                <input type="password" id="new-password" name="new_password" required minlength="6">
                            </div>
                            <div class="form-group">
                                <label for="confirm-password">Confirm New Password</label>
                                <input type="password" id="confirm-password" name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn">Change Password</button>
                        </form>
                    </div>

                    <!-- Danger Zone -->
                    <div class="settings-card danger-zone">
                        <h3>Danger Zone</h3>
                        <div class="danger-content">
                            <p><strong>Deactivate Account:</strong> Your account will be temporarily disabled. You can
                                reactivate it by logging in later.</p>
                            <div class="danger-actions">
                                <button type="button" id="deactivate-account-btn" class="btn btn-warning">Deactivate
                                    Account</button>
                            </div>

                            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                                <p><strong>Delete Account:</strong> Once you delete your account, there is no going
                                    back. Please be certain.</p>
                                <div class="danger-actions">
                                    <button type="button" id="delete-account-btn" class="btn btn-danger">Delete
                                        Account</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>


    <div id="deactivate-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Deactivate Account</h3>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to deactivate your account?</p>
                <p><strong>What happens when you deactivate:</strong></p>
                <ul>
                    <li>Your profile will be hidden from other users</li>
                    <li>You won't be able to log in</li>
                    <li>Your data will be preserved</li>
                    <li>You can reactivate by logging in anytime</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" id="cancel-deactivate" class="btn btn-secondary">Cancel</button>
                <button type="button" id="confirm-deactivate" class="btn btn-warning">Deactivate Account</button>
            </div>
        </div>
    </div>

    <!-- Delete Account Modal -->
    <div id="delete-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Delete Account</h3>
            </div>
            <div class="modal-body">
                <p>Are you absolutely sure you want to delete your account?</p>
                <p><strong>This action cannot be undone.</strong> All your data will be permanently deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" id="cancel-delete" class="btn btn-secondary">Cancel</button>
                <button type="button" id="confirm-delete" class="btn btn-danger">Delete Account</button>
            </div>
        </div>
    </div>

    <script src="js/dashboard.js"></script>
    <script>
        window.user_id = <?= json_encode($user_id) ?>;

        // Initialize deactivate modal functionality
        document.addEventListener('DOMContentLoaded', function () {
            const deactivateBtn = document.getElementById('deactivate-account-btn');
            const deactivateModal = document.getElementById('deactivate-modal');
            const cancelDeactivate = document.getElementById('cancel-deactivate');
            const confirmDeactivate = document.getElementById('confirm-deactivate');

            const deleteBtn = document.getElementById('delete-account-btn');
            const deleteModal = document.getElementById('delete-modal');
            const cancelDelete = document.getElementById('cancel-delete');

            // Deactivate modal
            if (deactivateBtn && deactivateModal) {
                deactivateBtn.addEventListener('click', () => {
                    deactivateModal.style.display = 'block';
                });

                cancelDeactivate?.addEventListener('click', () => {
                    deactivateModal.style.display = 'none';
                });

                // Close modal when clicking outside
                deactivateModal.addEventListener('click', (e) => {
                    if (e.target === deactivateModal) {
                        deactivateModal.style.display = 'none';
                    }
                });
            }

            // Delete modal
            if (deleteBtn && deleteModal) {
                deleteBtn.addEventListener('click', () => {
                    deleteModal.style.display = 'block';
                });

                cancelDelete?.addEventListener('click', () => {
                    deleteModal.style.display = 'none';
                });

                deleteModal.addEventListener('click', (e) => {
                    if (e.target === deleteModal) {
                        deleteModal.style.display = 'none';
                    }
                });
            }
        });
    </script>
</body>

</html>