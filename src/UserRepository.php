<?php
class UserRepository {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function add($user) {

        // 🔥 vérifier si email existe
        if ($this->findByEmail($user['email'])) {
            throw new Exception("Email déjà utilisé ❌");
        }

        $sql = "INSERT INTO users 
        (nom, email, password, telephone, adresse, ville, pays, date_naissance, role, created_at)
        VALUES (:nom, :email, :password, :telephone, :adresse, :ville, :pays, :date_naissance, :role, NOW())";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $user['nom'],
            'email' => $user['email'],
            'password' => password_hash($user['password'], PASSWORD_DEFAULT),
            'telephone' => $user['telephone'],
            'adresse' => $user['adresse'],
            'ville' => $user['ville'],
            'pays' => $user['pays'],
            'date_naissance' => $user['date_naissance'],
            'role' => $user['role'] ?? 'user'
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE users SET 
            nom=?, email=?, telephone=?, adresse=?, ville=?, pays=?, date_naissance=?
            WHERE id=?
        ");

        $stmt->execute([
            $data['nom'],
            $data['email'],
            $data['telephone'],
            $data['adresse'],
            $data['ville'],
            $data['pays'],
            $data['date_naissance'],
            $id
        ]);
    }

    public function updatePassword($id, $password) {
        $stmt = $this->pdo->prepare("
            UPDATE users SET password=? WHERE id=?
        ");

        $stmt->execute([
            password_hash($password, PASSWORD_DEFAULT),
            $id
        ]);
    }
}