<?php
// Controller/CandidatureController.php

include_once '../model/Database.php';
include_once '../model/Candidature.php';
include_once '../model/MailService.php';
include_once 'OffreController.php';

class CandidatureController
{
    public $model;
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getPdo();
        $this->model = $this;
    }

    /** C - CREATE : Enregistre une nouvelle candidature */
    public function create(Candidature $candidature)
    {
        if (!$candidature->valider()) {
            throw new Exception("Candidature invalide : " . implode(', ', $candidature->getErreurs()));
        }

        $sql = "INSERT INTO candidatures (id_offre, id_candidat, nom, email, cv_path, statut, date) 
                VALUES (:id_offre, :id_candidat, :nom, :email, :cv_path, :statut, NOW())";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id_offre' => $candidature->id_offre,
            'id_candidat' => $candidature->id_candidat,
            'nom' => $candidature->nom,
            'email' => $candidature->email,
            'cv_path' => $candidature->cv_path,
            'statut' => $candidature->statut
        ]);
    }

    /** R - READ : Récupère toutes les candidatures (BackOffice) */
    public function getAll()
    {
        try {
            $sql = "SELECT c.*, o.titre AS offre_titre
                    FROM candidatures c
                    INNER JOIN offres o ON c.id_offre = o.id
                    ORDER BY c.date DESC";

            $resultats = $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

            $candidatures = [];
            foreach ($resultats as $data) {
                $candidatures[] = Candidature::fromArray($data);
            }

            return $candidatures;
        } catch (Exception $e) {
            error_log("Erreur dans getAll(): " . $e->getMessage());
            return [];
        }
    }

    /** R - READ : Récupère une candidature par ID */
    public function getById($id)
    {
        $sql = "SELECT * FROM candidatures WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            return Candidature::fromArray($data);
        }

        return null;
    }

    /** U - UPDATE : Met à jour le statut d'une candidature */
    public function update(Candidature $candidature)
    {
        // Only validate the ID and statut fields, not all fields
        if (!$candidature->id || !$candidature->statut) {
            throw new Exception("ID et statut sont obligatoires pour la mise à jour");
        }

        $sql = "UPDATE candidatures 
                SET statut = :statut 
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'statut' => $candidature->statut,
            'id' => $candidature->id
        ]);
    }

    /** U - UPDATE : Met à jour toutes les informations d'une candidature */
    public function updateComplete(Candidature $candidature)
    {
        if (!$candidature->valider()) {
            throw new Exception("Candidature invalide pour mise à jour complète");
        }

        $sql = "UPDATE candidatures 
                SET id_offre = :id_offre, 
                    email = :email, 
                    cv_path = :cv_path, 
                    statut = :statut 
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id_offre' => $candidature->id_offre,
            'email' => $candidature->email,
            'cv_path' => $candidature->cv_path,
            'statut' => $candidature->statut,
            'id' => $candidature->id
        ]);
    }

    /** D - DELETE : Supprime une candidature */
    public function delete($id)
    {
        $candidature = $this->getById($id);
        if (!$candidature) {
            throw new Exception("Candidature non trouvée");
        }

        $sql = "DELETE FROM candidatures WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    // ==========================================================
    // MÉTHODES UTILITAIRES
    // ==========================================================

    /** Upload du fichier CV avec validation */
    private function uploadCV($file)
    {
        $uploadDir = '../uploads/cv/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedTypes = [
            'application/pdf' => 'pdf',
            'application/x-pdf' => 'pdf',
            'application/acrobat' => 'pdf',
            'application/vnd.pdf' => 'pdf',
            'text/pdf' => 'pdf',
            'text/x-pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx'
        ];

        $maxFileSize = 5 * 1024 * 1024;

        // Validation des erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            switch ($file['error']) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    throw new Exception("Le fichier est trop volumineux. Taille maximale: 5MB.");
                case UPLOAD_ERR_PARTIAL:
                    throw new Exception("Le fichier n'a été que partiellement téléchargé.");
                case UPLOAD_ERR_NO_FILE:
                    throw new Exception("Aucun fichier n'a été téléchargé.");
                case UPLOAD_ERR_NO_TMP_DIR:
                    throw new Exception("Dossier temporaire manquant.");
                case UPLOAD_ERR_CANT_WRITE:
                    throw new Exception("Échec de l'écriture du fichier sur le disque.");
                case UPLOAD_ERR_EXTENSION:
                    throw new Exception("Une extension PHP a arrêté le téléchargement.");
                default:
                    throw new Exception("Erreur inconnue lors du téléchargement.");
            }
        }

        // Validation du type de fichier
        if (!isset($allowedTypes[$file['type']])) {
            throw new Exception("Seuls les fichiers PDF et Word sont autorisés.");
        }

        // Validation de la taille
        if ($file['size'] > $maxFileSize) {
            throw new Exception("Le fichier est trop volumineux. Taille maximale: 5MB.");
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new Exception("Fichier non valide.");
        }

        // Génération d'un nom sécurisé
        $extension = $allowedTypes[$file['type']];
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['name']));
        $safeName = substr($safeName, 0, 100);
        $fileName = time() . '_' . uniqid() . '_' . $safeName . '.' . $extension;
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $targetPath;
        }

        throw new Exception("Erreur lors de l'upload du fichier.");
    }

    /** Récupère l'ID du candidat */
    private function getCandidatId()
    {
        // TODO: Remplacer par la session réelle
        return 1;
    }

    // ==========================================================
    // VALIDATION PHP
    // ==========================================================

    /** Validation complète du formulaire */
    private function validerFormulaire($postData, $filesData)
    {
        $erreurs = [];
        $donneesValides = [];

        // 1. Validation de l'email
        if (empty($postData['email'])) {
            $erreurs['email'] = "L'email est obligatoire.";
        } else {
            $email = filter_var(trim($postData['email']), FILTER_SANITIZE_EMAIL);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs['email'] = "Format d'email invalide.";
            } elseif (strlen($email) > 255) {
                $erreurs['email'] = "L'email ne doit pas dépasser 255 caractères.";
            } else {
                $donneesValides['email'] = $email;
            }
        }

        // 1.5. Validation du nom
        if (empty($postData['nom'])) {
            $erreurs['nom'] = "Le nom est obligatoire.";
        } else {
            $nom = trim($postData['nom']);
            $nom = stripslashes($nom);
            $nom = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
            if (strlen($nom) > 100) {
                $erreurs['nom'] = "Le nom ne doit pas dépasser 100 caractères.";
            } else {
                $donneesValides['nom'] = $nom;
            }
        }

        // 2. Validation de l'offre
        if (empty($postData['id_offre'])) {
            $erreurs['id_offre'] = "Veuillez sélectionner une offre.";
        } else {
            $id_offre = filter_var($postData['id_offre'], FILTER_VALIDATE_INT);
            if (!$id_offre || $id_offre <= 0) {
                $erreurs['id_offre'] = "Offre invalide.";
            } else {
                $offreController = new OffreController();
                $offre = $offreController->getById($id_offre);
                if (!$offre) {
                    $erreurs['id_offre'] = "L'offre sélectionnée n'existe pas.";
                } else {
                    $donneesValides['id_offre'] = $id_offre;
                }
            }
        }

        // 3. Validation du fichier CV
        if (!isset($filesData['cv_file']) || $filesData['cv_file']['error'] !== UPLOAD_ERR_OK) {
            $erreurs['cv_file'] = "Veuillez sélectionner un fichier CV.";
        } else {
            $file = $filesData['cv_file'];

            // Validation du type MIME
            $allowedMimeTypes = [
                'application/pdf',
                'application/x-pdf',
                'application/acrobat',
                'application/vnd.pdf',
                'text/pdf',
                'text/x-pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ];

            // Vérification plus précise du type de fichier
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mimeType, $allowedMimeTypes)) {
                $erreurs['cv_file'] = "Type de fichier non autorisé. Formats acceptés: PDF, DOC, DOCX.";
            }

            // Validation de la taille
            $maxFileSize = 5 * 1024 * 1024; // 5MB
            if ($file['size'] > $maxFileSize) {
                $erreurs['cv_file'] = "Le fichier est trop volumineux. Taille maximale: 5MB.";
            }

            // Validation du nom de fichier
            $fileName = basename($file['name']);
            if (strlen($fileName) > 255) {
                $erreurs['cv_file'] = "Le nom du fichier est trop long.";
            }

            // Validation des caractères dangereux
            if (preg_match('/[\/\\\<\>\:\"\|\?\*]/', $fileName)) {
                $erreurs['cv_file'] = "Le nom du fichier contient des caractères non autorisés.";
            }
        }

        // 4. Validation supplémentaire : vérifier si déjà postulé
        if (empty($erreurs) && isset($donneesValides['email']) && isset($donneesValides['id_offre'])) {
            if ($this->verifierCandidatureExistante($donneesValides['id_offre'], $donneesValides['email'])) {
                $erreurs['form'] = "Une candidature avec cet email existe déjà pour cette offre.";
            }
        }

        return [
            'erreurs' => $erreurs,
            'donnees' => $donneesValides
        ];
    }

    // ==========================================================
    // LOGIQUE DU CONTRÔLEUR
    // ==========================================================

    /** index(): Affiche la liste des candidatures */
    public function index()
    {
        $candidatures = $this->model->getAll();
        require '../View/Candidatures/index.php';
    }

    /** postuler(): Gestion complète du formulaire */
    public function postuler()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $candidature = new Candidature();
        $id_offre_prefill = $_GET['id_offre'] ?? '';
        $offre_info = null;
        $offres = [];
        $erreurs = [];
        $donneesFormulaire = [];

        // Récupération des offres
        $offreController = new OffreController();
        $offres = $offreController->getAll();

        // Pré-remplissage depuis l'URL
        if ($id_offre_prefill) {
            $offre_info = $offreController->getById($id_offre_prefill);
            if ($offre_info) {
                $candidature->setIdOffre($id_offre_prefill);
            }
        }

        // Traitement du formulaire POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validation PHP complète
            $validation = $this->validerFormulaire($_POST, $_FILES);
            $erreurs = $validation['erreurs'];
            $donneesValides = $validation['donnees'];

            if (empty($erreurs)) {
                try {
                    // Upload du CV
                    $cv_path = $this->uploadCV($_FILES['cv_file']);

                    // Création de l'objet Candidature
                    $candidature->setEmail($donneesValides['email']);
                    $candidature->setNom($donneesValides['nom']);
                    $candidature->setIdOffre($donneesValides['id_offre']);
                    $candidature->setCvPath($cv_path);
                    $candidature->setIdCandidat($this->getCandidatId());
                    $candidature->setStatut('En attente');

                    // Validation de l'objet complet
                    if (!$candidature->valider()) {
                        $erreurs = array_merge($erreurs, $candidature->getErreurs());
                        $_SESSION['form_erreurs'] = $erreurs;
                        $_SESSION['form_data'] = $_POST;
                    } else {
                        // Enregistrement en base de données
                        if ($this->create($candidature)) {
                            // Send confirmation email to candidate (non-blocking)
                            try {
                                // Fetch proper offer info from submitted ID
                                $offreSubmitted = $offreController->getById($donneesValides['id_offre']);
                                $offerTitle = $offreSubmitted ? $offreSubmitted->titre : 'Candidature Spontanée';

                                $mailService = new MailService();
                                $mailService->sendApplicationConfirmationEmail(
                                    $donneesValides['email'],
                                    $donneesValides['nom'],
                                    $offerTitle
                                );
                            } catch (Exception $emailError) {
                                error_log("Email sending error: " . $emailError->getMessage());
                                // Continue anyway - email is not blocking
                            }

                            $_SESSION['message_success'] = "Votre candidature pour le poste \"$offerTitle\" a été envoyée avec succès !";
                            header('Location: CandidatureController.php?action=postuler');
                            exit;
                        } else {
                            throw new Exception("Erreur lors de l'enregistrement de la candidature.");
                        }
                    }

                } catch (Exception $e) {
                    $erreurs['form'] = $e->getMessage();
                    $_SESSION['form_erreurs'] = $erreurs;
                    $_SESSION['form_data'] = $_POST;
                }
            } else {
                // Stockage des erreurs en session
                $_SESSION['form_erreurs'] = $erreurs;
                $_SESSION['form_data'] = $_POST;
                $donneesFormulaire = $_POST;
            }
        }

        // Récupération des données de session (en cas d'erreur)
        if (isset($_SESSION['form_erreurs'])) {
            $erreurs = $_SESSION['form_erreurs'];
            $donneesFormulaire = $_SESSION['form_data'] ?? [];

            // Pré-remplir l'objet candidature
            if (isset($donneesFormulaire['email'])) {
                $candidature->setEmail($donneesFormulaire['email']);
            }
            if (isset($donneesFormulaire['id_offre'])) {
                $candidature->setIdOffre($donneesFormulaire['id_offre']);
            }

            // Nettoyage de la session
            unset($_SESSION['form_erreurs']);
            unset($_SESSION['form_data']);
        }

        // Passage des variables à la vue
        require '../View/Candidatures/form.php';
    }

    /** succes(): Page de confirmation */
    public function succes()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $message = $_SESSION['message_success'] ?? "Candidature envoyée avec succès !";
        unset($_SESSION['message_success']);

        require '../View/Candidatures/succes.php';
    }

    /** traiter(): Met à jour le statut */
    public function traiter()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id = $_GET['id'] ?? null;
        $nouveau_statut = $_GET['statut'] ?? null;

        if ($id && $nouveau_statut) {
            $candidature = $this->getById($id);
            if ($candidature) {
                $candidature->setStatut($nouveau_statut);

                if ($candidature->valider()) {
                    if ($this->update($candidature)) {
                        $_SESSION['message_success'] = "Candidature " . strtolower($nouveau_statut) . " avec succès.";
                    } else {
                        $_SESSION['message_erreur'] = "Erreur lors de la mise à jour du statut.";
                    }
                } else {
                    $_SESSION['message_erreur'] = "Statut invalide.";
                }
            }
        }
        header('Location: CandidatureController.php?action=index');
        exit;
    }

    /** supprimer(): Supprime une candidature */
    public function supprimer()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                if ($this->delete($id)) {
                    $_SESSION['message_success'] = "Candidature supprimée avec succès.";
                }
            } catch (Exception $e) {
                $_SESSION['message_erreur'] = $e->getMessage();
            }
        }
        header('Location: CandidatureController.php?action=index');
        exit;
    }

    /** getCandidaturesByOffre(): Récupère les candidatures pour une offre */
    public function getCandidaturesByOffre($id_offre)
    {
        $sql = "SELECT c.*, o.titre AS offre_titre
                FROM candidatures c
                INNER JOIN offres o ON c.id_offre = o.id
                WHERE c.id_offre = :id_offre
                ORDER BY c.date DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_offre' => $id_offre]);
        $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $candidatures = [];
        foreach ($resultats as $data) {
            $candidatures[] = Candidature::fromArray($data);
        }

        return $candidatures;
    }

    /** getStats(): Récupère les statistiques */
    public function getStats()
    {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN statut = 'En attente' THEN 1 ELSE 0 END) as en_attente,
                SUM(CASE WHEN statut = 'Acceptée' THEN 1 ELSE 0 END) as acceptees,
                SUM(CASE WHEN statut = 'Refusée' THEN 1 ELSE 0 END) as refusees
                FROM candidatures";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** verifierCandidatureExistante(): Vérifie si une candidature existe déjà */
    public function verifierCandidatureExistante($id_offre, $email)
    {
        $sql = "SELECT COUNT(*) FROM candidatures 
                WHERE id_offre = :id_offre AND email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_offre' => $id_offre,
            'email' => $email
        ]);

        return $stmt->fetchColumn() > 0;
    }

    /** Valider une candidature depuis des données brutes */
    public function validerCandidature($donnees)
    {
        $candidature = new Candidature();
        return $candidature->validerDepuisPost($donnees);
    }
}
// ... (end of class)

// Routing Logic
// Routing Logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    if (isset($_GET['action'])) {
        $controller = new CandidatureController();
        $action = $_GET['action'];

        switch ($action) {
            case 'postuler':
                $controller->postuler();
                break;
            case 'succes':
                $controller->succes();
                break;
            case 'index':
                $controller->index();
                break;
            case 'candidatures':
                $controller->index();
                break;
            case 'traiter':
                $controller->traiter();
                break;
            case 'supprimer':
                $controller->supprimer();
                break;
            default:
                $controller->index();
                break;
        }
    } else {
        // Default action if no action is specified
        $controller = new CandidatureController();
        $controller->index();
    }
}
?>