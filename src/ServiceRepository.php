<?php
class ServiceRepository {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        return $this->pdo->query("SELECT * FROM services")->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM services WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function add($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO services (nom, description, prix, duree, image, avis, client)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['nom'],
            $data['description'],
            $data['prix'],
            $data['duree'],
            $data['image'],
            $data['avis'],
            $data['client']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE services SET nom=?, description=?, prix=?, duree=?, image=?, avis=?, client=?
            WHERE id=?
        ");
        $stmt->execute([
            $data['nom'],
            $data['description'],
            $data['prix'],
            $data['duree'],
            $data['image'],
            $data['avis'],
            $data['client'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM services WHERE id=?");
        $stmt->execute([$id]);
    }
}