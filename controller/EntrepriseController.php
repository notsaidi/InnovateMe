<?php
require_once '../config.php';

class EntrepriseModel {
    private $id;
    private $user_id;
    private $company_name;
    private $industry;
    private $address;
    private $description;
    private $phone;
    private $created_at;
    private $updated_at;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->user_id = $data['user_id'] ?? null;
        $this->company_name = $data['company_name'] ?? '';
        $this->industry = $data['industry'] ?? '';
        $this->address = $data['address'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->phone = $data['phone'] ?? '';
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getUserId() { return $this->user_id; }
    public function getCompanyName() { return $this->company_name; }
    public function getIndustry() { return $this->industry; }
    public function getAddress() { return $this->address; }
    public function getDescription() { return $this->description; }
    public function getPhone() { return $this->phone; }
    public function getCreatedAt() { return $this->created_at; }
    public function getUpdatedAt() { return $this->updated_at; }

    // Setters
    public function setCompanyName($company_name) { $this->company_name = $company_name; }
    public function setIndustry($industry) { $this->industry = $industry; }
    public function setAddress($address) { $this->address = $address; }
    public function setDescription($description) { $this->description = $description; }
    public function setPhone($phone) { $this->phone = $phone; }

    // Static methods for DB operations
    public static function getProfile($user_id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM entreprises WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new self($data) : null;
    }

    public static function createProfile($user_id) {
        global $pdo;
        $stmt = $pdo->prepare("
            INSERT INTO entreprises (user_id, company_name, industry, address, description, phone)
            VALUES (?, '', '', '', '', '')
        ");
        return $stmt->execute([$user_id]);
    }

    public static function updateCompany($user_id, $company_name, $industry, $address, $description, $phone) {
        global $pdo;
        $stmt = $pdo->prepare("
            UPDATE entreprises 
            SET company_name = ?, industry = ?, address = ?, description = ?, phone = ?, updated_at = NOW()
            WHERE user_id = ?
        ");
        return $stmt->execute([$company_name, $industry, $address, $description, $phone, $user_id]);
    }
}
