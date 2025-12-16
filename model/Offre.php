<?php
class Offre {
    public $id;
    public $titre;
    public $description;
    public $id_entreprise;
    public $date_publication;

    // GETTERS (optionnels mais présents)
    public function getId() {
        return $this->id;
    }

    public function getTitre() {
        return $this->titre;
    }

    public function getDescription() {
        return $this->description;
    }

    public function getIdEntreprise() {
        return $this->id_entreprise;
    }

    public function getDatePublication() {
        return $this->date_publication;
    }

    // SETTERS (optionnels mais présents)
    public function setId($id) {
        $this->id = $id;
        return $this;
    }

    public function setTitre($titre) {
        $this->titre = $titre;
        return $this;
    }

    public function setDescription($description) {
        $this->description = $description;
        return $this;
    }

    public function setIdEntreprise($id_entreprise) {
        $this->id_entreprise = $id_entreprise;
        return $this;
    }

    public function setDatePublication($date_publication) {
        $this->date_publication = $date_publication;
        return $this;
    }
}