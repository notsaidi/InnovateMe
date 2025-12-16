<?php
require_once '../config.php';

class EntrepriseModel
{

    // Get entreprise info for current user
    public static function getProfile($user_id)
    {
        global $pdo;
        $stmt = $pdo->prepare("
            SELECT * FROM entreprises WHERE user_id = ?
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create a new entreprise profile (if not exists)
    public static function createProfile($user_id, $company_name = '')
    {
        global $pdo;
        // Ensure pdo is available
        if (!isset($pdo)) {
            $pdo = Database::getPdo();
        }
        $stmt = $pdo->prepare("
            INSERT INTO entreprises (user_id, company_name, industry, address, description, phone)
            VALUES (?, ?, '', '', '', '')
        ");
        return $stmt->execute([$user_id, $company_name]);
    }

    // Update entreprise info
    public static function update_company($user_id, $company_name, $industry, $address, $description, $phone)
    {
        global $pdo;
        $stmt = $pdo->prepare("
            UPDATE entreprises 
            SET company_name = ?, industry = ?, address = ?, description = ?, phone = ?, updated_at = NOW()
            WHERE user_id = ?
        ");
        return $stmt->execute([$company_name, $industry, $address, $description, $phone, $user_id]);
    }
    // Get all enterprises for dropdowns
    public static function getAll()
    {
        global $pdo;
        // Use Database::getPdo() if $pdo is not available, but the file uses global $pdo
        if (!isset($pdo)) {
            $pdo = Database::getPdo();
        }
        $stmt = $pdo->query("SELECT id, company_name FROM entreprises ORDER BY company_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
