<?php
class UserModel
{
    private ?int $id = null;
    private ?string $name = null;
    private ?string $email = null;
    private ?string $password = null;
    private ?string $role = null;
    private ?PDO $pdo = null;

    public function __construct(?PDO $pdo = null, array $data = [])
    {
        $this->pdo = $pdo;
        if (!empty($data)) {
            $this->loadFromArray($data);
        }
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function getPassword(): ?string
    {
        return $this->password;
    }
    public function getRole(): ?string
    {
        return $this->role;
    }

    // Setters
    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }
    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }
    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }
    public function setRole(string $role): self
    {
        $this->role = $role;
        return $this;
    }

    // Convert to array
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'role' => $this->role,
        ];
    }

    // Create new user
    public function create(string $name, string $email, string $password, string $role): bool
    {
        if (!$this->pdo)
            throw new Exception("PDO instance required");



        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([$name, $email, $hashed_password, $role]);

        if ($result) {
            $this->id = (int) $this->pdo->lastInsertId();
            $this->name = $name;
            $this->email = $email;
            $this->password = $hashed_password;
            $this->role = $role;
        }

        return $result;
    }

    // Find user by email (used in AuthController)
    public function getByEmail(string $email): array|false
    {
        if (!$this->pdo)
            throw new Exception("PDO instance required");

        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user)
            $this->loadFromArray($user);
        return $user ?: false;
    }

    // Get user by ID
    public function getById(int $id): array|false
    {
        if (!$this->pdo)
            throw new Exception("PDO instance required");

        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user)
            $this->loadFromArray($user);
        return $user ?: false;
    }

    // Update user
    public function update(array $data): bool
    {
        if (!$this->pdo)
            throw new Exception("PDO instance required");
        if (empty($data['id']))
            throw new Exception("User ID required");

        $fields = [];
        $params = [];

        foreach (['name', 'email', 'role'] as $key) {
            if (isset($data[$key])) {
                $fields[] = "$key = ?";
                $params[] = $data[$key];
            }
        }

        if (!empty($data['password'])) {
            $fields[] = "password = ?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $params[] = $data['id'];
        $stmt = $this->pdo->prepare("UPDATE users SET " . implode(',', $fields) . " WHERE id = ?");
        return $stmt->execute($params);
    }

    // Update only password
    public function updatePassword(int $id, string $newPassword): bool
    {
        return $this->update(['id' => $id, 'password' => $newPassword]);
    }

    // Get all users
    public function getAllUsers(): array
    {
        if (!$this->pdo)
            throw new Exception("PDO instance required");
        $stmt = $this->pdo->prepare("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Delete user
    public function delete(int $id): bool
    {
        if (!$this->pdo)
            throw new Exception("PDO instance required");
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Check if user exists
    public function userExists(int $id): bool
    {
        if (!$this->pdo)
            throw new Exception("PDO instance required");

        $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    // Helper: load from array
    private function loadFromArray(array $data): void
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->name = $data['name'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->password = $data['password'] ?? null;
        $this->role = $data['role'] ?? null;
    }
    public function getAllDeactivatedUsers(): array
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, user_id, name, email, role, phone, address, bio, avatar, reason, created_at
                FROM deactivated_users
                ORDER BY created_at DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error fetching deactivated users: ' . $e->getMessage());
            return [];
        }
    }

    public function deactivateUser(int $id, ?string $reason = null): bool
    {
        if (!$this->pdo)
            throw new Exception("PDO instance required");

        // Get user data
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user)
            return false;

        // Insert into deactivated_users
        $stmtInsert = $this->pdo->prepare("
        INSERT INTO deactivated_users (user_id, name, email, role, reason, deactivated_at, created_at, avatar, bio)
        VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, ?)
    ");
        $stmtInsert->execute([
            $user['id'],
            $user['name'],
            $user['email'],
            $user['role'],
            $reason,
            $user['created_at'] ?? null,
            $user['avatar'] ?? null,
            $user['bio'] ?? null
        ]);

        // Delete from users
        $stmtDelete = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmtDelete->execute([$id]);
    }


    // Get deactivated user by email
    public function getDeactivatedByEmail(string $email): array|false
    {
        if (!$this->pdo) {
            throw new Exception("PDO instance required");
        }

        $stmt = $this->pdo->prepare("SELECT * FROM deactivated_users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
    }

    // Get deactivated user by ID
    public function getDeactivatedById(int $user_id): array|false
    {
        if (!$this->pdo) {
            throw new Exception("PDO instance required");
        }

        $stmt = $this->pdo->prepare("SELECT * FROM deactivated_users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
    }


}
?>