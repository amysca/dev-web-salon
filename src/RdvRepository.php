<?php

class RdvRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // ✅ Ajouter RDV
    public function add(array $rdv): bool {
        $sql = "INSERT INTO rdv 
        (user_id, service_id, date, heure, statut, created_at)
        VALUES (:user_id, :service_id, :date, :heure, :statut, NOW())";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'user_id' => $rdv['user_id'],
            'service_id' => $rdv['service_id'],
            'date' => $rdv['date'],
            'heure' => $rdv['heure'],
            'statut' => $rdv['statut']
        ]);
    }

    // ✅ Vérifier disponibilité (IMPORTANT)
    public function isAvailable($date, $heure): bool {
        $sql = "SELECT COUNT(*) FROM rdv 
                WHERE date = :date AND heure = :heure AND statut != 'annule'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'date' => $date,
            'heure' => $heure
        ]);

        return $stmt->fetchColumn() == 0;
    }

    // Tous les RDV
    public function all(): array {
    $sql = "SELECT rdv.*, users.nom AS user_nom
            FROM rdv
            JOIN users ON rdv.user_id = users.id
            ORDER BY date DESC";

    return $this->pdo->query($sql)->fetchAll();
}
    // RDV par user
    public function findByUser(int $userId): array {
        $stmt = $this->pdo->prepare("SELECT * FROM rdv WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    // Update statut
    public function update(int $id, array $data): bool {
        $sql = "UPDATE rdv SET statut = :statut WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'statut' => $data['statut'],
            'id' => $id
        ]);
    }

    // Supprimer
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM rdv WHERE id = ?");
        return $stmt->execute([$id]);
    }
}