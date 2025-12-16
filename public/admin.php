<?php
define('ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR . '..');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'config.php';
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Controller' . DIRECTORY_SEPARATOR . 'OffreController.php';
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Controller' . DIRECTORY_SEPARATOR . 'CandidatureController.php';
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Model' . DIRECTORY_SEPARATOR . 'Offre.php';
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Model' . DIRECTORY_SEPARATOR . 'Candidature.php';
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Model' . DIRECTORY_SEPARATOR . 'MailService.php';
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Model' . DIRECTORY_SEPARATOR . 'Database.php';

// Initialiser les variables
$action = $_GET['action'] ?? 'dashboard';
$section = $_GET['section'] ?? 'offres';
$filter = $_GET['filter'] ?? 'all'; // Add filter parameter

$offreController = new OffreController();
$candidatureController = new CandidatureController();

// Initialiser les variables de données
$offres = [];
$candidatures = [];
$offresAll = []; // Keep all offres for stats
$candidaturesAll = []; // Keep all candidatures for stats

// Charger les données selon la section
switch ($section) {
    case 'offres':
        $offresAll = $offreController->getAll();
        $candidaturesAll = $candidatureController->getAll();

        // Apply filter
        if ($filter === 'techcorp') {
            $offres = array_filter($offresAll, fn($o) => isset($o->id_entreprise) && $o->id_entreprise == 1);
        } elseif ($filter === 'innovate') {
            $offres = array_filter($offresAll, fn($o) => isset($o->id_entreprise) && $o->id_entreprise == 2);
        } else {
            $offres = $offresAll;
        }
        $candidatures = $candidaturesAll;
        break;

    case 'candidatures':
        $candidaturesAll = $candidatureController->getAll();
        $offresAll = $offreController->getAll();

        // Apply filter
        if ($filter === 'pending') {
            $candidatures = array_filter($candidaturesAll, function ($c) {
                if (is_object($c) && method_exists($c, 'getStatut')) {
                    return $c->getStatut() === 'En attente';
                } elseif (is_array($c) && isset($c['statut'])) {
                    return $c['statut'] === 'En attente';
                } elseif (is_object($c) && property_exists($c, 'statut')) {
                    return $c->statut === 'En attente';
                }
                return false;
            });
        } elseif ($filter === 'accepted') {
            $candidatures = array_filter($candidaturesAll, function ($c) {
                if (is_object($c) && method_exists($c, 'getStatut')) {
                    return $c->getStatut() === 'Acceptée';
                } elseif (is_array($c) && isset($c['statut'])) {
                    return $c['statut'] === 'Acceptée';
                } elseif (is_object($c) && property_exists($c, 'statut')) {
                    return $c->statut === 'Acceptée';
                }
                return false;
            });
        } elseif ($filter === 'rejected') {
            $candidatures = array_filter($candidaturesAll, function ($c) {
                if (is_object($c) && method_exists($c, 'getStatut')) {
                    return $c->getStatut() === 'Refusée';
                } elseif (is_array($c) && isset($c['statut'])) {
                    return $c['statut'] === 'Refusée';
                } elseif (is_object($c) && property_exists($c, 'statut')) {
                    return $c->statut === 'Refusée';
                }
                return false;
            });
        } else {
            $candidatures = $candidaturesAll;
        }
        $offres = $offresAll;
        break;

    default:
        $offresAll = $offreController->getAll();
        $candidaturesAll = $candidatureController->getAll();
        $offres = $offresAll;
        $candidatures = $candidaturesAll;
        break;
}

// Gérer les actions
switch ($action) {
    case 'dashboard':
        // Les données sont déjà chargées selon la section
        break;
    case 'admin_ajouter':
        include ROOT_PATH . '/view/adminHeader.php';
        $offreController->admin_ajouter();
        // Le footer est inclus dans la vue
        exit;
    case 'admin_editer':
        include ROOT_PATH . '/view/adminHeader.php';
        $offreController->admin_editer();
        // Le footer est inclus dans la vue
        exit;
    case 'admin_supprimer':
        $offreController->admin_supprimer();
        exit;
    case 'traiter_candidature':
        $id = $_GET['id'] ?? null;
        $statut = $_GET['statut'] ?? null;
        if ($id && $statut) {
            $candidature = $candidatureController->getById($id);
            if ($candidature) {
                $candidature->setStatut($statut);
                $candidatureController->update($candidature);

                // Send decision email (non-blocking)
                try {
                    $offre = $offreController->getById($candidature->id_offre);
                    $offerTitle = $offre ? $offre->titre : 'Offre';
                    $isApproved = ($statut === 'Acceptée');

                    $mailService = new MailService();
                    $mailService->sendDecisionEmail($candidature->email, $candidature->getNom(), $offerTitle, $isApproved);
                } catch (Exception $emailError) {
                    error_log("Email sending error: " . $emailError->getMessage());
                    // Continue anyway - email is not blocking
                }


                $_SESSION['success_message'] = "La candidature a été " . ($statut === 'Acceptée' ? 'acceptée' : 'refusée') . " avec succès.";
            }
        }
        header('Location: admin.php?section=candidatures');
        exit;
    case 'supprimer_candidature':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $candidatureController->delete($id);
        }
        header('Location: admin.php?section=candidatures');
        exit;
    default:
        // Les données sont déjà chargées
        break;
}

// Calcul des statistiques (avec vérification que les variables existent)
$stats = [
    'total_offres' => is_array($offresAll) ? count($offresAll) : 0,
    'offres_techcorp' => is_array($offresAll) ? count(array_filter($offresAll, fn($o) => isset($o->id_entreprise) && $o->id_entreprise == 1)) : 0,
    'offres_innovate' => is_array($offresAll) ? count(array_filter($offresAll, fn($o) => isset($o->id_entreprise) && $o->id_entreprise == 2)) : 0,
    'total_candidatures' => is_countable($candidaturesAll) ? count($candidaturesAll) : 0,
    'candidatures_attente' => 0,
    'candidatures_acceptees' => 0,
    'candidatures_refusees' => 0
];

// Count candidatures status correctly (handling both objects and arrays)
if (is_countable($candidaturesAll)) {
    foreach ($candidaturesAll as $candidature) {
        // Handle both object and array formats
        if (is_object($candidature) && method_exists($candidature, 'getStatut')) {
            $statut = $candidature->getStatut();
        } elseif (is_array($candidature) && isset($candidature['statut'])) {
            $statut = $candidature['statut'];
        } elseif (is_object($candidature) && property_exists($candidature, 'statut')) {
            $statut = $candidature->statut;
        } else {
            continue;
        }

        if ($statut === 'En attente') {
            $stats['candidatures_attente']++;
        } elseif ($statut === 'Acceptée') {
            $stats['candidatures_acceptees']++;
        } elseif ($statut === 'Refusée') {
            $stats['candidatures_refusees']++;
        }
    }
}
?>

<?php include ROOT_PATH . '/view/adminHeader.php'; ?>

<style>
    /* Specific overrides for this page to match the requested look */
    /* Note: Styles placed here will be in the body but browsers handle this fine for admin panels */

    .section-nav {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
        border-bottom: 2px solid #eee;
        padding-bottom: 0;
    }

    .section-nav-item {
        padding: 10px 20px;
        font-weight: 500;
        color: #555;
        text-decoration: none;
        border-bottom: 3px solid transparent;
        transition: all 0.3s;
        margin-bottom: -2px;
    }

    .section-nav-item:hover {
        color: #107acc;
    }

    .section-nav-item.active {
        color: #107acc;
        border-bottom-color: #107acc;
        font-weight: 600;
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .status-pending {
        background: #fff7e6;
        color: #fa8c16;
        border: 1px solid #ffe7ba;
    }

    .status-accepted {
        background: #f6ffed;
        color: #52c41a;
        border: 1px solid #b7eb8f;
    }

    .status-rejected {
        background: #fff1f0;
        color: #f5222d;
        border: 1px solid #ffa39e;
    }

    .status-tech {
        background: #e6f7ff;
        color: #1890ff;
        border: 1px solid #91d5ff;
    }

    .status-innovate {
        background: #f9f0ff;
        color: #722ed1;
        border: 1px solid #d3adf7;
    }

    .action-btn-group {
        display: flex;
        gap: 8px;
    }

    .btn-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-view {
        background: #e6f7ff;
        color: #1890ff;
    }

    .btn-view:hover {
        background: #1890ff;
        color: white;
    }

    .btn-edit {
        background: #fff0f6;
        color: #eb2f96;
    }

    .btn-edit:hover {
        background: #eb2f96;
        color: white;
    }

    .btn-delete {
        background: #fff1f0;
        color: #f5222d;
    }

    .btn-delete:hover {
        background: #f5222d;
        color: white;
    }

    /* Stats Card Adaptation */
    .stat-card-custom {
        cursor: pointer;
        transition: transform 0.2s;
    }

    .stat-card-custom:hover {
        transform: translateY(-5px);
    }

    .stat-card-custom.active {
        ring: 2px solid #107acc;
        background: #f0f9ff;
    }
</style>


<!-- Page Header -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
    <div>
        <h2 class="section-title">Administration</h2>
        <p style="color:#888;">Gestion des Offres et Candidatures</p>
    </div>
    <?php if ($section === 'offres'): ?>
        <a href="admin.php?section=offres&action=admin_ajouter"
            style="background:#107acc; color:white; padding:12px 24px; border-radius:10px; text-decoration:none; font-weight:500; box-shadow: 0 4px 6px rgba(16, 122, 204, 0.2);">
            <i class="fas fa-plus" style="margin-right:8px;"></i> Nouvelle Offre
        </a>
    <?php endif; ?>

</div>

<!-- Flash Message -->
<?php if (isset($_SESSION['success_message'])): ?>
    <div
        style="background: #f6ffed; border: 1px solid #b7eb8f; color: #52c41a; padding: 15px; border-radius: 8px; margin-bottom: 25px; display: flex; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <i class="fas fa-check-circle" style="font-size: 20px; margin-right: 15px;"></i>
        <span style="font-weight: 500;"><?= htmlspecialchars($_SESSION['success_message']) ?></span>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<!-- Section Navigation -->
<div class="section-nav">
    <a href="admin.php?section=offres" class="section-nav-item <?= $section === 'offres' ? 'active' : '' ?>">
        💼 Offres d'emploi
    </a>
    <a href="admin.php?section=candidatures"
        class="section-nav-item <?= $section === 'candidatures' ? 'active' : '' ?>">
        📄 Candidatures
    </a>
</div>

<!-- Stats Grid -->
<div class="stats-grid"
    style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <?php if ($section === 'offres'): ?>
        <a href="admin.php?section=offres&filter=all"
            class="stat-card stat-card-custom <?= $filter === 'all' ? 'active' : '' ?>"
            style="text-decoration:none; color:inherit;">
            <div class="stat-info">
                <h3><?= $stats['total_offres'] ?></h3>
                <p>Total Offres</p>
            </div>
            <div class="stat-icon-box" style="background: rgba(16, 122, 204, 0.1); color: #107acc;">💼</div>
        </a>
        <a href="admin.php?section=offres&filter=techcorp"
            class="stat-card stat-card-custom <?= $filter === 'techcorp' ? 'active' : '' ?>"
            style="text-decoration:none; color:inherit;">
            <div class="stat-info">
                <h3><?= $stats['offres_techcorp'] ?></h3>
                <p>TechCorp</p>
            </div>
            <div class="stat-icon-box" style="background: rgba(24, 144, 255, 0.1); color: #1890ff;">🏢</div>
        </a>
        <a href="admin.php?section=offres&filter=innovate"
            class="stat-card stat-card-custom <?= $filter === 'innovate' ? 'active' : '' ?>"
            style="text-decoration:none; color:inherit;">
            <div class="stat-info">
                <h3><?= $stats['offres_innovate'] ?></h3>
                <p>Innovate Inc.</p>
            </div>
            <div class="stat-icon-box" style="background: rgba(114, 46, 209, 0.1); color: #722ed1;">🚀</div>
        </a>
    <?php else: ?>
        <a href="admin.php?section=candidatures&filter=all"
            class="stat-card stat-card-custom <?= $filter === 'all' ? 'active' : '' ?>"
            style="text-decoration:none; color:inherit;">
            <div class="stat-info">
                <h3><?= $stats['total_candidatures'] ?></h3>
                <p>Total Candidatures</p>
            </div>
            <div class="stat-icon-box" style="background: rgba(16, 122, 204, 0.1); color: #107acc;">📄</div>
        </a>
        <a href="admin.php?section=candidatures&filter=pending"
            class="stat-card stat-card-custom <?= $filter === 'pending' ? 'active' : '' ?>"
            style="text-decoration:none; color:inherit;">
            <div class="stat-info">
                <h3><?= $stats['candidatures_attente'] ?></h3>
                <p>En Attente</p>
            </div>
            <div class="stat-icon-box" style="background: rgba(250, 140, 22, 0.1); color: #fa8c16;">⏳</div>
        </a>
        <a href="admin.php?section=candidatures&filter=accepted"
            class="stat-card stat-card-custom <?= $filter === 'accepted' ? 'active' : '' ?>"
            style="text-decoration:none; color:inherit;">
            <div class="stat-info">
                <h3><?= $stats['candidatures_acceptees'] ?></h3>
                <p>Acceptées</p>
            </div>
            <div class="stat-icon-box" style="background: rgba(82, 196, 26, 0.1); color: #52c41a;">✅</div>
        </a>
        <a href="admin.php?section=candidatures&filter=rejected"
            class="stat-card stat-card-custom <?= $filter === 'rejected' ? 'active' : '' ?>"
            style="text-decoration:none; color:inherit;">
            <div class="stat-info">
                <h3><?= $stats['candidatures_refusees'] ?></h3>
                <p>Refusées</p>
            </div>
            <div class="stat-icon-box" style="background: rgba(245, 34, 45, 0.1); color: #f5222d;">❌</div>
        </a>
    <?php endif; ?>
</div>

<!-- Filter Indicator -->
<?php if ($filter !== 'all'): ?>
    <div style="margin-bottom: 20px; display:flex; align-items:center; gap:10px;">
        <span style="font-weight:500; color:#555;">Filtre actif:</span>
        <span
            style="background:#e6f7ff; color:#0050b3; padding:5px 12px; border-radius:15px; font-size:13px; font-weight:500;">
            <?php
            switch ($filter) {
                case 'techcorp':
                    echo 'Offres TechCorp';
                    break;
                case 'innovate':
                    echo 'Offres Innovate Inc.';
                    break;
                case 'pending':
                    echo 'En attente';
                    break;
                case 'accepted':
                    echo 'Acceptées';
                    break;
                case 'rejected':
                    echo 'Refusées';
                    break;
            }
            ?>
            <a href="admin.php?section=<?= $section ?>&filter=all"
                style="margin-left:8px; color:#ff4d4f; text-decoration:none; font-weight:bold;">&times;</a>
        </span>
    </div>
<?php endif; ?>

<!-- Main Content Table -->
<div class="table-card"
    style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);">
    <?php if ($section === 'offres'): ?>
        <div class="section-title" style="margin-bottom: 20px; font-weight:600; font-size:1.1em;">Liste des Offres</div>

        <?php if (empty($offres)): ?>
            <div style="text-align:center; padding:40px; color:#888;">
                <i class="fas fa-briefcase" style="font-size:48px; opacity:0.3; margin-bottom:15px;"></i>
                <p>Aucune offre trouvée.</p>
            </div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">ID</th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Titre</th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Entreprise
                        </th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Description
                        </th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Date</th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Actions
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($offres as $offre): ?>
                        <tr>
                            <td style="padding: 15px; border-bottom: 1px solid #eee; font-weight:500;">
                                #<?= htmlspecialchars($offre->id) ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee; font-weight:600; color:#2d3436;">
                                <?= htmlspecialchars($offre->titre) ?>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <span class="status-badge <?= $offre->id_entreprise == 1 ? 'status-tech' : 'status-innovate' ?>">
                                    <?= htmlspecialchars($offre->id_entreprise == 1 ? 'TechCorp' : 'Innovate Inc.') ?>
                                </span>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee; color:#636e72;">
                                <?= htmlspecialchars(substr($offre->description, 0, 60)) ?>
                                <?= strlen($offre->description) > 60 ? '...' : '' ?>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee; color:#888; font-size:0.9em;">
                                <?= htmlspecialchars($offre->date_publication) ?>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <div class="action-btn-group">
                                    <a href="index.php?controller=offre&action=details&id=<?= $offre->id ?>" target="_blank"
                                        class="btn-icon btn-view" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="admin.php?section=offres&action=admin_editer&id=<?= $offre->id ?>"
                                        class="btn-icon btn-edit" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="admin.php?section=offres&action=admin_supprimer&id=<?= $offre->id ?>"
                                        class="btn-icon btn-delete" title="Supprimer" onclick="confirmDelete(event, this.href)">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    <?php else: ?>
        <div class="section-title" style="margin-bottom: 20px; font-weight:600; font-size:1.1em;">Liste des Candidatures
        </div>

        <?php if (empty($candidatures)): ?>
            <div style="text-align:center; padding:40px; color:#888;">
                <i class="fas fa-file-alt" style="font-size:48px; opacity:0.3; margin-bottom:15px;"></i>
                <p>Aucune candidature trouvée.</p>
            </div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">ID</th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Candidat &
                            Offre</th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">CV</th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Date</th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Statut</th>
                        <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Actions
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidatures as $candidature):
                        // Extract data from object or array
                        if (is_object($candidature)) {
                            $c_id = $candidature->getId() ?? $candidature->id ?? 'N/A';
                            $offre_titre = isset($candidature->offre_titre) ? $candidature->offre_titre : 'Offre inconnue';
                            $email = $candidature->getEmail() ?? $candidature->email ?? 'N/A';
                            $cv_path = $candidature->getCvPath() ?? $candidature->cv_path ?? '#';
                            $date = $candidature->getDate() ?? $candidature->date ?? 'N/A';
                            $statut = $candidature->getStatut() ?? $candidature->statut ?? 'En attente';
                        } else {
                            $c_id = $candidature['id'] ?? 'N/A';
                            $offre_titre = $candidature['offre_titre'] ?? 'Offre inconnue';
                            $email = $candidature['email'] ?? 'N/A';
                            $cv_path = $candidature['cv_path'] ?? '#';
                            $date = $candidature['date'] ?? 'N/A';
                            $statut = $candidature['statut'] ?? 'En attente';
                        }
                        ?>
                        <tr>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">#<?= htmlspecialchars($c_id) ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <div style="font-weight:600; color:#2d3436;"><?= htmlspecialchars($email) ?></div>
                                <div style="font-size:0.9em; color:#888;">Pour: <?= htmlspecialchars($offre_titre) ?></div>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <a href="<?= htmlspecialchars($cv_path) ?>" target="_blank"
                                    style="color: #107acc; text-decoration: none; display:inline-flex; align-items:center; gap:5px;">
                                    <i class="fas fa-file-pdf"></i> Voir le CV
                                </a>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee; color:#888; font-size:0.9em;">
                                <?= htmlspecialchars($date) ?>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <span class="status-badge 
                                    <?= $statut === 'En attente' ? 'status-pending' :
                                        ($statut === 'Acceptée' ? 'status-accepted' : 'status-rejected') ?>">
                                    <?= htmlspecialchars($statut) ?>
                                </span>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <div class="action-btn-group">
                                    <?php if ($statut === 'En attente'): ?>
                                        <a href="admin.php?section=candidatures&action=traiter_candidature&id=<?= $c_id ?>&statut=Acceptée"
                                            class="btn-icon" style="background:#f6ffed; color:#52c41a;" title="Accepter">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        <a href="admin.php?section=candidatures&action=traiter_candidature&id=<?= $c_id ?>&statut=Refusée"
                                            class="btn-icon" style="background:#fff1f0; color:#f5222d;" title="Refuser"
                                            onclick="return confirm('Refuser cette candidature ?')">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="admin.php?section=candidatures&action=supprimer_candidature&id=<?= $c_id ?>"
                                        class="btn-icon btn-delete" title="Supprimer" onclick="return confirm('Définitif ?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    <?php endif; ?>
</div>
</div>

<!-- Custom Delete Confirmation Modal -->
<div id="deleteModal"
    style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center; backdrop-filter: blur(5px);">
    <div
        style="background:white; padding:30px; border-radius:15px; width:400px; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,0.2); animation: popIn 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28);">
        <div
            style="width:70px; height:70px; background:#fff1f0; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
            <i class="fas fa-trash-alt" style="font-size:30px; color:#ff4d4f;"></i>
        </div>
        <h3 style="margin-bottom:10px; color:#2d3436; font-size: 1.5rem;">Supprimer l'offre ?</h3>
        <p style="color:#636e72; margin-bottom:25px; line-height: 1.5;">
            Êtes-vous sûr de vouloir supprimer cette offre ?<br>
            <span style="font-size:0.9em; color:#ff4d4f;">Cette action est irréversible.</span>
        </p>
        <div style="display:flex; justify-content:center; gap:15px;">
            <button onclick="closeDeleteModal()"
                style="background:#f1f2f6; border:none; padding:12px 24px; border-radius:10px; cursor:pointer; font-weight:600; color:#57606f; transition:all 0.2s;">
                Annuler
            </button>
            <a id="confirmDeleteBtn" href="#"
                style="background:#ff4d4f; color:white; padding:12px 24px; border-radius:10px; text-decoration:none; font-weight:600; display:inline-block; transition:all 0.2s; box-shadow: 0 4px 15px rgba(255, 77, 79, 0.3);">
                Oui, supprimer
            </a>
        </div>
    </div>
</div>

<style>
    @keyframes popIn {
        0% {
            transform: scale(0.8);
            opacity: 0;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>

<script>
    function confirmDelete(e, url) {
        e.preventDefault();
        document.getElementById('confirmDeleteBtn').href = url;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>

<?php include ROOT_PATH . '/view/adminFooter.php'; ?>