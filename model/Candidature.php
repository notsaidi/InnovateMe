<?php
// Model/Candidature.php

class Candidature
{
    // Propriétés correspondant aux colonnes de la table 'candidatures'
    public $id;
    public $id_offre;       // Clé étrangère vers l'offre concernée
    public $id_candidat;    // Identifiant du candidat qui postule
    public $nom;            // Nom du candidat (NEW)
    public $email;          // Email du candidat
    public $cv_path;        // Chemin ou nom du fichier CV
    public $date;           // Date de candidature
    public $statut;         // Ex: 'En attente', 'Acceptée', 'Refusée'
    public $offre_titre;    // Titre de l'offre (Joined)

    // Propriétés pour les erreurs
    private $erreurs = [];

    /**
     * Constructeur optionnel pour initialiser les propriétés.
     */
    public function __construct()
    {
        // Initialisation par défaut si nécessaire
        $this->date = date('Y-m-d H:i:s');
        $this->statut = 'En attente';
        $this->erreurs = [];
    }

    // ==========================================================
    // VALIDATION DES DONNÉES
    // ==========================================================

    /** Valide toutes les propriétés de la candidature */
    public function valider()
    {
        $this->erreurs = [];

        // Validation de l'ID offre
        if (!is_numeric($this->id_offre) || $this->id_offre <= 0) {
            $this->ajouterErreur('id_offre', "L'ID de l'offre est invalide.");
        }

        // Validation de l'ID candidat
        if (!is_numeric($this->id_candidat) || $this->id_candidat <= 0) {
            $this->ajouterErreur('id_candidat', "L'ID du candidat est invalide.");
        }

        // Validation du nom
        if (empty($this->nom)) {
            $this->ajouterErreur('nom', "Le nom est obligatoire.");
        } elseif (strlen($this->nom) > 100) {
            $this->ajouterErreur('nom', "Le nom ne doit pas dépasser 100 caractères.");
        }

        // Validation de l'email
        if (empty($this->email)) {
            $this->ajouterErreur('email', "L'email est obligatoire.");
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->ajouterErreur('email', "L'email n'est pas valide.");
        } elseif (strlen($this->email) > 255) {
            $this->ajouterErreur('email', "L'email ne doit pas dépasser 255 caractères.");
        }

        // Validation du chemin CV
        if (empty($this->cv_path)) {
            $this->ajouterErreur('cv_path', "Le chemin du CV est obligatoire.");
        } elseif (strlen($this->cv_path) > 255) {
            $this->ajouterErreur('cv_path', "Le chemin du CV est trop long.");
        }

        // Validation du statut
        $statutsValides = ['En attente', 'Acceptée', 'Refusée'];
        if (!in_array($this->statut, $statutsValides)) {
            $this->ajouterErreur('statut', "Le statut n'est pas valide.");
        }

        // Validation de la date
        if (!empty($this->date)) {
            $dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $this->date);
            if (!$dateObj || $dateObj->format('Y-m-d H:i:s') !== $this->date) {
                $this->ajouterErreur('date', "La date n'est pas au format valide.");
            }
        }

        return empty($this->erreurs);
    }

    /** Valide les données depuis un tableau POST */
    public function validerDepuisPost($donneesPost)
    {
        $this->erreurs = [];

        // Nettoyer et valider chaque champ
        if (isset($donneesPost['id_offre'])) {
            $this->id_offre = $this->nettoyerNombre($donneesPost['id_offre']);
            if ($this->id_offre <= 0) {
                $this->ajouterErreur('id_offre', "Veuillez sélectionner une offre.");
            }
        }

        if (isset($donneesPost['nom'])) {
            $this->nom = $this->nettoyerTexte($donneesPost['nom']);
            if (empty($this->nom)) {
                $this->ajouterErreur('nom', "Le nom est obligatoire.");
            } elseif (strlen($this->nom) > 100) {
                $this->ajouterErreur('nom', "Le nom ne doit pas dépasser 100 caractères.");
            }
        }

        if (isset($donneesPost['email'])) {
            $this->email = $this->nettoyerTexte($donneesPost['email']);
            if (empty($this->email)) {
                $this->ajouterErreur('email', "L'email est obligatoire.");
            } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
                $this->ajouterErreur('email', "L'email n'est pas valide.");
            }
        }

        // Pour l'ID candidat (simulé pour l'instant)
        $this->id_candidat = 1; // À remplacer par l'ID du candidat connecté

        // Pour le statut
        $this->statut = 'En attente';

        return $this->valider();
    }

    // ==========================================================
    // MÉTHODES UTILITAIRES DE VALIDATION
    // ==========================================================

    /** Nettoie un texte (supprime les balises, espaces) */
    private function nettoyerTexte($texte)
    {
        if (is_null($texte))
            return '';
        $texte = trim($texte);
        $texte = stripslashes($texte);
        $texte = htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
        return $texte;
    }

    /** Nettoie un nombre */
    private function nettoyerNombre($nombre)
    {
        $nombre = $this->nettoyerTexte($nombre);
        return is_numeric($nombre) ? (int) $nombre : 0;
    }

    // Dans la classe Candidature
    /** Ajoute une erreur */
    public function ajouterErreur($champ, $message)
    {
        $this->erreurs[$champ] = $message;
        return $this;
    }

    /** Vérifie si un champ a une erreur */
    public function aErreur($champ)
    {
        return isset($this->erreurs[$champ]);
    }

    /** Récupère l'erreur d'un champ */
    public function getErreur($champ)
    {
        return $this->erreurs[$champ] ?? '';
    }

    /** Récupère toutes les erreurs */
    public function getErreurs()
    {
        return $this->erreurs;
    }

    /** Vérifie s'il y a des erreurs */
    public function aDesErreurs()
    {
        return !empty($this->erreurs);
    }

    // ==========================================================
    // GETTERS
    // ==========================================================

    public function getId()
    {
        return $this->id;
    }

    public function getIdOffre()
    {
        return $this->id_offre;
    }

    public function getIdCandidat()
    {
        return $this->id_candidat;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getCvPath()
    {
        return $this->cv_path;
    }

    public function getDate()
    {
        return $this->date;
    }

    public function getStatut()
    {
        return $this->statut;
    }

    // ==========================================================
    // SETTERS (avec validation optionnelle)
    // ==========================================================

    public function setId($id)
    {
        $this->id = $this->nettoyerNombre($id);
        return $this;
    }

    public function setIdOffre($id_offre)
    {
        $this->id_offre = $this->nettoyerNombre($id_offre);
        return $this;
    }

    public function setIdCandidat($id_candidat)
    {
        $this->id_candidat = $this->nettoyerNombre($id_candidat);
        return $this;
    }

    public function setNom($nom)
    {
        $this->nom = $this->nettoyerTexte($nom);
        return $this;
    }

    public function setEmail($email)
    {
        $this->email = $this->nettoyerTexte($email);
        return $this;
    }

    public function setCvPath($cv_path)
    {
        $this->cv_path = $this->nettoyerTexte($cv_path);
        return $this;
    }

    public function setDate($date)
    {
        $this->date = $this->nettoyerTexte($date);
        return $this;
    }

    public function setStatut($statut)
    {
        $statutsValides = ['En attente', 'Acceptée', 'Refusée'];
        $statut = $this->nettoyerTexte($statut);

        if (in_array($statut, $statutsValides)) {
            $this->statut = $statut;
        }
        return $this;
    }

    // ==========================================================
    // MÉTHODES DE SÉRIALISATION
    // ==========================================================

    /** Convertit l'objet en tableau */
    public function toArray()
    {
        return [
            'id' => $this->id,
            'id_offre' => $this->id_offre,
            'id_candidat' => $this->id_candidat,
            'nom' => $this->nom,
            'email' => $this->email,
            'cv_path' => $this->cv_path,
            'date' => $this->date,
            'statut' => $this->statut
        ];
    }

    /** Crée une candidature depuis un tableau */
    public static function fromArray($data)
    {
        $candidature = new Candidature();

        if (isset($data['id']))
            $candidature->setId($data['id']);
        if (isset($data['id_offre']))
            $candidature->setIdOffre($data['id_offre']);
        if (isset($data['id_candidat']))
            $candidature->setIdCandidat($data['id_candidat']);
        if (isset($data['email']))
            $candidature->setEmail($data['email']);
        if (isset($data['cv_path']))
            $candidature->setCvPath($data['cv_path']);
        if (isset($data['date']))
            $candidature->setDate($data['date']);
        if (isset($data['statut']))
            $candidature->setStatut($data['statut']);
        if (isset($data['offre_titre']))
            $candidature->offre_titre = $data['offre_titre'];

        return $candidature;
    }
}
?>