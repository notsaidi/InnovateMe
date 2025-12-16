<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'entreprise') {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entreprise Dashboard</title>
    <link rel="stylesheet" href="templatemo-graph-page.css">
</head>

<body>
    <div class="dashboard-container">

        <!-- HEADER -->
        <header class="dashboard-header">
            <h1>Entreprise Dashboard</h1>
            <div class="user-info">
                <span><?= htmlspecialchars($user_name) ?> (Entreprise)</span>
                <a href="#" id="logout-btn" class="btn btn-secondary">Logout</a>
            </div>
        </header>

        <!-- MESSAGE DIV -->
        <div id="message" style="display:none; padding:10px; text-align:center;"></div>

        <main class="dashboard-main">

            <!-- SIDEBAR -->
            <div class="sidebar">
                <nav>
                    <ul>
                        <li><a href="#" class="nav-link active" data-section="company">Company Profile</a></li>
                        <li><a href="#" class="nav-link" data-section="settings">Settings</a></li>
                    </ul>
                </nav>
            </div>

            <div class="content">

                <!-- COMPANY PROFILE -->
                <section id="company-section" class="section active">
                    <h2>Company Profile</h2>
                    <form id="entreprise-form">
                        <div class="form-group">
                            <label>Company Name</label>
                            <input type="text" id="company-name">
                        </div>
                        <div class="form-group">
                            <label>Industry</label>
                            <input type="text" id="company-industry">
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" id="company-phone">
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea id="company-address"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea id="company-description"></textarea>
                        </div>
                        <button class="btn" type="submit">Update Company Info</button>
                    </form>
                </section>

                <!-- SETTINGS -->
                <section id="settings-section" class="section">
                    <h2>Account Settings</h2>

                    <form id="password-form">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" id="current-password">
                        </div>

                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" id="new-password">
                        </div>

                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" id="confirm-password">
                        </div>

                        <button class="btn">Change Password</button>
                    </form>



                    <div class="settings-card danger-zone">
                        <h3>Danger Zone</h3>
                        <div class="danger-content">
                            <p>Once you delete your account, there is no going back. Please be certain.</p>
                            <button type="button" id="delete-account-btn" class="btn btn-danger">Delete Account</button>
                        </div>
                    </div>
                </section>
                <!-- Delete Confirmation Modal -->
                <div id="delete-modal" class="modal" style="display: none;">
                    <div class="modal-content">
                        <h3>Confirm User Deletion</h3>
                        <p>Are you sure you want to delete this user? This action cannot be undone.</p>
                        <div class="modal-actions">
                            <button type="button" id="confirm-delete" class="btn btn-danger">Yes, Delete User</button>
                            <button type="button" id="cancel-delete" class="btn btn-secondary">Cancel</button>
                        </div>
                    </div>
                </div>

                <!-- Delete Account Confirmation Modal -->
                <div id="delete-account-modal" class="modal" style="display: none;">
                    <div class="modal-content">
                        <h3>Confirm Account Deletion</h3>
                        <p>Are you sure you want to delete your account? This action cannot be undone.</p>
                        <div class="modal-actions">
                            <button type="button" id="confirm-account-delete" class="btn btn-danger">Yes, Delete My
                                Account</button>
                            <button type="button" id="cancel-account-delete" class="btn btn-secondary">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Pass PHP session ID to JS -->
    <script>
        window.user_id = <?= json_encode($user_id) ?>;
    </script>

    <script src="js/entreprise_dashboard.js"></script>
</body>

</html>