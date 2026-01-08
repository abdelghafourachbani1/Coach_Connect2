<?php

abstract class User {

    protected int $id;
    protected string $nom;
    protected string $prenom;
    protected string $email;
    protected string $password; 
    protected string $role; 
    protected string $statut; 
    protected DateTime $date_creation;

    public function __construct(string $nom, string $prenom, string $email, string $password) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT); 
        $this->statut = 'actif'; 
        $this->date_creation = new DateTime();
    }

    abstract public function getPermissions(): array;

    public function login(string $email, string $password): bool{
        try {
            $db = Database::getInstance()->getConnection();

            $query = "SELECT * FROM users WHERE email = :email AND statut = 'actif' LIMIT 1";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $this->id = $user['id'];
                $this->nom = $user['nom'];
                $this->prenom = $user['prenom'];
                $this->email = $user['email'];
                $this->password = $user['password'];
                $this->role = $user['role'];
                $this->statut = $user['statut'];
                $this->date_creation = new DateTime($user['date_creation']);

                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['user_id'] = $this->id;
                $_SESSION['user_role'] = $this->role;
                $_SESSION['user_email'] = $this->email;
                $_SESSION['user_nom'] = $this->nom . ' ' . $this->prenom;

                return true;
            }

            return false;
        } catch (PDOException $e) {
            error_log("Erreur de connexion: " . $e->getMessage());
            return false;
        }
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = array();

        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        session_destroy();
    }

    public function updateProfile(array $data): bool
    {
        try {
            require_once __DIR__ . '/../config/database.php';
            $db = Database::getInstance()->getConnection();

            $fields = [];
            $params = [':id' => $this->id];

            if (isset($data['nom']) && !empty($data['nom'])) {
                $fields[] = "nom = :nom";
                $params[':nom'] = $data['nom'];
                $this->nom = $data['nom'];
            }

            if (isset($data['prenom']) && !empty($data['prenom'])) {
                $fields[] = "prenom = :prenom";
                $params[':prenom'] = $data['prenom'];
                $this->prenom = $data['prenom'];
            }

            if (isset($data['email']) && !empty($data['email'])) {
                // Vérification que l'email n'est pas déjà utilisé
                $checkQuery = "SELECT id FROM users WHERE email = :email AND id != :id";
                $checkStmt = $db->prepare($checkQuery);
                $checkStmt->bindParam(':email', $data['email']);
                $checkStmt->bindParam(':id', $this->id);
                $checkStmt->execute();

                if ($checkStmt->rowCount() > 0) {
                    throw new Exception("Cet email est déjà utilisé.");
                }

                $fields[] = "email = :email";
                $params[':email'] = $data['email'];
                $this->email = $data['email'];
            }

            if (isset($data['password']) && !empty($data['password'])) {
                $fields[] = "password = :password";
                $params[':password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                $this->password = $params[':password'];
            }

            // Si aucun champ à mettre à jour
            if (empty($fields)) {
                return false;
            }

            // Exécution de la requête
            $query = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
            $stmt = $db->prepare($query);

            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }

            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Erreur de mise à jour du profil: " . $e->getMessage());
            return false;
        }
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function isActif(): bool
    {
        return $this->statut === 'actif';
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getNomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function getDateCreation(): DateTime
    {
        return $this->date_creation;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPassword(string $password): void
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    protected function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
    }

    public function setDateCreation(DateTime $date): void
    {
        $this->date_creation = $date;
    }

    public function save(): bool {
        try {
            require_once __DIR__ . '/../config/database.php';
            $db = Database::getInstance()->getConnection();

            $query = "INSERT INTO users (nom, prenom, email, password, role, statut, date_creation) 
                        VALUES (:nom, :prenom, :email, :password, :role, :statut, :date_creation)";

            $stmt = $db->prepare($query);
            $stmt->bindParam(':nom', $this->nom);
            $stmt->bindParam(':prenom', $this->prenom);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':password', $this->password);
            $stmt->bindParam(':role', $this->role);
            $stmt->bindParam(':statut', $this->statut);
            $dateString = $this->date_creation->format('Y-m-d H:i:s');
            $stmt->bindParam(':date_creation', $dateString);

            if ($stmt->execute()) {
                $this->id = (int) $db->lastInsertId();
                return true;
            }

            return false;
        } catch (PDOException $e) {
            error_log("Erreur de sauvegarde: " . $e->getMessage());
            return false;
        }
    }

    public static function findById(int $id) {
        try {
            require_once __DIR__ . '/../config/database.php';
            $db = Database::getInstance()->getConnection();

            $query = "SELECT * FROM users WHERE id = :id LIMIT 1";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$data) {
                return null;
            }

            switch ($data['role']) {
                case 'admin':
                    require_once __DIR__ . '/Admin.php';
                    $user = new Admin($data['nom'], $data['prenom'], $data['email'], '');
                    break;
                case 'organisateur':
                    require_once __DIR__ . '/Organisateur.php';
                    $user = new Organisateur($data['nom'], $data['prenom'], $data['email'], '');
                    break;
                case 'acheteur':
                    require_once __DIR__ . '/Acheteur.php';
                    $user = new Acheteur($data['nom'], $data['prenom'], $data['email'], '');
                    break;
                default:
                    return null;
            }

            $user->setId($data['id']);
            $user->password = $data['password']; 
            $user->setStatut($data['statut']);
            $user->setDateCreation(new DateTime($data['date_creation']));

            return $user;
        } catch (PDOException $e) {
            error_log("Erreur de chargement: " . $e->getMessage());
            return null;
        }
    }
}
