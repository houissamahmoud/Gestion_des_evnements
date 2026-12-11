<?php
require_once __DIR__ . '/../../config/Database.php';

// Modèle pour la gestion des événements
class Event {
    private $conn;
    private $table = 'events';

    // Propriétés
    public $id_event;
    public $titre;
    public $description;
    public $date_debut;
    public $date_fin;
    public $lieu;
    public $organisateur;
    public $type_event;
    public $capacite_max;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    // Compter le nombre total d'événements
    public function count() {
        $stmt = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table}");
        return $stmt->fetch()['total'];
    }

    // Compter avec filtres
    public function countFiltered($whereClause, $params) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} $whereClause";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetch()['total'];
    }

    // Récupérer les événements récents (limité)
    public function getRecent($limit = 3) {
        $sql = "SELECT * FROM {$this->table} LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Récupérer les événements avec pagination et filtres
    public function getAllPaginated($whereClause, $params, $start, $limit) {
        $sql = "SELECT * FROM {$this->table} $whereClause ORDER BY date_debut DESC LIMIT :start, :limit";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':start', $start, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // Récupérer un événement par son ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id_event = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Ajouter un événement
    public function create() {
        $sql = "INSERT INTO {$this->table} (titre, description, date_debut, date_fin, lieu, organisateur, type_event, capacite_max) 
                VALUES (:titre, :description, :date_debut, :date_fin, :lieu, :organisateur, :type_event, :capacite_max)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':titre' => $this->titre,
            ':description' => $this->description,
            ':date_debut' => $this->date_debut,
            ':date_fin' => $this->date_fin,
            ':lieu' => $this->lieu,
            ':organisateur' => $this->organisateur,
            ':type_event' => $this->type_event,
            ':capacite_max' => $this->capacite_max
        ]);
    }

    // Supprimer un événement
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_event = ?");
        return $stmt->execute([$id]);
    }

    // Récupérer les types d'événements avec leur nombre
    public function getTypeStats() {
        $stmt = $this->conn->query("SELECT type_event, COUNT(*) as count FROM {$this->table} GROUP BY type_event");
        return $stmt->fetchAll();
    }
    // Récupérer les événements récents d'un organisateur
    public function getRecentByOrganisateur($nom_organisateur, $limit = 3) {
        $sql = "SELECT e.*, COUNT(i.id_inscription) as inscrits_count 
                FROM {$this->table} e
                LEFT JOIN inscriptions i ON e.id_event = i.id_event
                WHERE e.organisateur = :organisateur 
                GROUP BY e.id_event
                ORDER BY e.date_debut DESC 
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':organisateur', $nom_organisateur);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Récupérer les types d'événements d'un organisateur
    public function getTypeStatsByOrganisateur($nom_organisateur) {
        $sql = "SELECT type_event, COUNT(*) as count 
                FROM {$this->table} 
                WHERE organisateur = :organisateur 
                GROUP BY type_event";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':organisateur', $nom_organisateur);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Compter les événements d'un organisateur
    public function countByOrganisateur($nom_organisateur) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE organisateur = :organisateur");
        $stmt->bindValue(':organisateur', $nom_organisateur);
        $stmt->execute();
        return $stmt->fetch()['total'];
    }
    // Récupérer tous les événements d'un organisateur avec pagination
    public function getAllByOrganisateur($nom_organisateur, $search, $start, $limit) {
        $sql = "SELECT e.*, COUNT(i.id_inscription) as inscrits_count 
                FROM {$this->table} e
                LEFT JOIN inscriptions i ON e.id_event = i.id_event
                WHERE e.organisateur = :organisateur
                AND e.titre LIKE :search
                GROUP BY e.id_event
                ORDER BY e.date_debut DESC 
                LIMIT :start, :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':organisateur', $nom_organisateur);
        $stmt->bindValue(':search', "%$search%");
        $stmt->bindValue(':start', $start, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Compter avec recherche
    public function countByOrganisateurFiltered($nom_organisateur, $search) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE organisateur = :organisateur 
                AND titre LIKE :search";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':organisateur', $nom_organisateur);
        $stmt->bindValue(':search', "%$search%");
        $stmt->execute();
        return $stmt->fetch()['total'];
    }
    public function update() {
    $sql = "UPDATE {$this->table} SET
                titre       = :titre,
                description = :description,
                date_debut  = :date_debut,
                date_fin    = :date_fin,
                lieu        = :lieu,
                type_event  = :type_event,
                capacite_max= :capacite_max
            WHERE id_event  = :id_event";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        ':titre'        => $this->titre,
        ':description'  => $this->description,
        ':date_debut'   => $this->date_debut,
        ':date_fin'     => $this->date_fin,
        ':lieu'         => $this->lieu,
        ':type_event'   => $this->type_event,
        ':capacite_max' => $this->capacite_max,
        ':id_event'     => $this->id_event,
    ]);
}
    public function getParticipantsByEvent($id_event) {
        $stmt = $this->conn->prepare("
            SELECT p.* FROM participants p
            JOIN inscriptions i ON p.id_cand = i.id_cand
            WHERE i.id_event = ?
        ");
        $stmt->execute([$id_event]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getInscritsCount($id_event) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM inscriptions WHERE id_event = ?");
        $stmt->execute([$id_event]);
        return $stmt->fetchColumn();
    }
}
?>
