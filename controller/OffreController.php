<?php
include_once '../config.php';
include_once '../model/Database.php';
include_once '../model/Offre.php';
include_once '../model/EntrepriseModel.php';

class OffreController
{
    public $model;
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getPdo();
        $this->model = $this;
    }

    public function create(Offre $offre)
    {
        $sql = "INSERT INTO offres (titre, description, id_entreprise)
VALUES (:titre, :description, :id_entreprise)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'titre' => $offre->titre,
            'description' => $offre->description,
            'id_entreprise' => $offre->id_entreprise
        ]);
    }

    public function getAll()
    {
        $sql = "SELECT * FROM offres ORDER BY date_publication DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_CLASS, 'Offre');
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM offres WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Offre');
        return $stmt->fetch();
    }

    public function update(Offre $offre)
    {
        $sql = "UPDATE offres SET titre = :titre, description = :description, id_entreprise = :id_entreprise
WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'titre' => $offre->titre,
            'description' => $offre->description,
            'id_entreprise' => $offre->id_entreprise,
            'id' => $offre->id
        ]);
    }

    public function delete($id)
    {
        // D'abord supprimer les candidatures associées
        $this->deleteCandidaturesByOffre($id);

        // Ensuite supprimer l'offre
        $sql = "DELETE FROM offres WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /** Supprime toutes les candidatures d'une offre */
    private function deleteCandidaturesByOffre($id_offre)
    {
        // Ensure table exists or handle error silently if not?
// For now trusting user that table exists.
        try {
            $sql = "DELETE FROM candidatures WHERE id_offre = :id_offre";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute(['id_offre' => $id_offre]);
        } catch (Exception $e) {
            return false; // Table might not exist or other error
        }
    }

    // === MÉTHODES D'ACTIONS (VUES) ===

    public function index()
    {
        $offres = $this->model->getAll();
        include '../view/Offres/index.php';
    }

    public function details()
    {
        $id = $_GET['id'] ?? null;
        $offre = $this->model->getById($id);

        if (!$offre) {
            die("Offre non trouvée.");
        }

        include '../view/Offres/details.php';
    }

    public function ajouter()
    {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['titre']))) {
                $erreurs[] = "Le titre est obligatoire.";
            }
            if (empty(trim($_POST['description']))) {
                $erreurs[] = "La description est obligatoire.";
            }
            if (strlen(trim($_POST['titre'])) < 5) {
                $erreurs[] = "Le titre doit faire au moins 5 caractères.";
            }
            if
            (empty($_POST['id_entreprise']) || !is_numeric($_POST['id_entreprise'])) {
                $erreurs[] = "L'ID de l'entreprise est invalide.";
            }
            if (empty($erreurs)) {
                $nouvelleOffre = new Offre();
                $nouvelleOffre->titre = $_POST['titre'];
                $nouvelleOffre->description = $_POST['description'];
                $nouvelleOffre->id_entreprise = (int) $_POST['id_entreprise'];

                $this->model->create($nouvelleOffre);

                header('Location: OffreController.php?action=index');
                exit;
            }
        }



        $entreprises = EntrepriseModel::getAll();
        include '../view/Offres/ajouter.php';
    }

    public function editer()
    {
        $erreurs = [];
        $id = $_GET['id'] ?? null;
        $offre = $this->model->getById($id);

        if (!$offre) {
            die("Offre non trouvée.");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['titre']))) {
                $erreurs[] = "Le titre est obligatoire.";
            }
            if (empty(trim($_POST['description']))) {
                $erreurs[] = "La description est obligatoire.";
            }
            if (strlen(trim($_POST['titre'])) < 5) {
                $erreurs[] = "Le titre doit faire au moins 5 caractères.";
            }
            if
            (empty($_POST['id_entreprise']) || !is_numeric($_POST['id_entreprise'])) {
                $erreurs[] = "L'ID de l'entreprise est invalide.";
            }
            if (empty($erreurs)) {
                $offre->titre = $_POST['titre'];
                $offre->description = $_POST['description'];
                $offre->id_entreprise = (int) $_POST['id_entreprise'];

                $this->model->update($offre);
                header('Location: OffreController.php?action=index');
                exit;
            }
        }

        $entreprises = EntrepriseModel::getAll();
        include '../view/Offres/editer.php';
    }

    public function supprimer()
    {
        $id = $_GET['id'] ?? null;
        if ($id && is_numeric($id)) {
            $this->delete($id);
        }
        header('Location: OffreController.php?action=index');
        exit;
    }

    // === ADMIN METHODS ===

    public function admin_ajouter()
    {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['titre']))) {
                $erreurs[] = "Le titre est obligatoire.";
            }
            if (empty(trim($_POST['description']))) {
                $erreurs[] = "La description est obligatoire.";
            }
            if (strlen(trim($_POST['titre'])) < 5) {
                $erreurs[] = "Le titre doit faire au moins 5 caractères.";
            }
            if (empty($_POST['id_entreprise']) || !is_numeric($_POST['id_entreprise'])) {
                $erreurs[] = "L'ID de l'entreprise est invalide.";
            }

            if (empty($erreurs)) {
                $nouvelleOffre = new Offre();
                $nouvelleOffre->titre = $_POST['titre'];
                $nouvelleOffre->description = $_POST['description'];
                $nouvelleOffre->id_entreprise = (int) $_POST['id_entreprise'];

                $this->model->create($nouvelleOffre);

                // Redirect to admin panel
                header('Location: admin.php?section=offres');
                exit;
            }
        }

        // Fetch enterprises for the dropdown
        $entreprises = EntrepriseModel::getAll();

        // Use standard path if ROOT_PATH not defined
        $viewPath = defined('ROOT_PATH') ?
            ROOT_PATH . '/view/Offres/ajouter_admin.php' :
            '../view/Offres/ajouter_admin.php';

        include $viewPath;
    }

    public function admin_editer()
    {
        $erreurs = [];
        $id = $_GET['id'] ?? null;
        $offre = $this->model->getById($id);

        if (!$offre) {
            die("Offre non trouvée.");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['titre']))) {
                $erreurs[] = "Le titre est obligatoire.";
            }
            if (empty(trim($_POST['description']))) {
                $erreurs[] = "La description est obligatoire.";
            }
            if (strlen(trim($_POST['titre'])) < 5) {
                $erreurs[] = "Le titre doit faire au moins 5 caractères.";
            }
            if (empty($_POST['id_entreprise']) || !is_numeric($_POST['id_entreprise'])) {
                $erreurs[] = "L'ID de l'entreprise est invalide.";
            }

            if (empty($erreurs)) {
                $offre->titre = $_POST['titre'];
                $offre->description = $_POST['description'];
                $offre->id_entreprise = (int) $_POST['id_entreprise'];

                $this->model->update($offre);

                // Redirect to admin panel
                header('Location: admin.php?section=offres');
                exit;
            }
        }

        // Fetch enterprises for the dropdown
        $entreprises = EntrepriseModel::getAll();

        // Use standard path if ROOT_PATH not defined
        $viewPath = defined('ROOT_PATH') ?
            ROOT_PATH . '/view/Offres/editer_admin.php' :
            '../view/Offres/editer_admin.php';

        include $viewPath;
    }

    public function admin_supprimer()
    {
        $id = $_GET['id'] ?? null;
        if ($id && is_numeric($id)) {
            $this->delete($id);
        }
        header('Location: admin.php?section=offres');
        exit;
    }
}

// Routing Logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    if (isset($_GET['action'])) {
        $controller = new OffreController();
        $action = $_GET['action'];

        switch ($action) {
            case 'index':
                $controller->index();
                break;
            case 'ajouter':
                $controller->ajouter();
                break;
            case 'editer':
                $controller->editer();
                break;
            case 'supprimer':
                $controller->supprimer();
                break;
            case 'details':
                $controller->details();
                break;
            default:
                $controller->index();
                break;
        }
    } else {
        $controller = new OffreController();
        $controller->index();
    }
}