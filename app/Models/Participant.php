<?php
require_once __DIR__ . '/../../config/Database.php';

// Modèle pour la gestion des participants
class Participant {
    private $conn;
    private $table = 'participants';

    // Propriétés
    public $id_cand;
    public $nom;
    public $prenom;
    public $departement;
    public $email;
    public $motdepasse;
    public $confirm_mdp;
    public $role;
    public $sexe;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    // Compter le nombre total de participants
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

    // Récupérer les participants avec pagination et filtres
    public function getAllPaginated($whereClause, $params, $start, $limit) {
        $sql = "SELECT * FROM {$this->table} $whereClause ORDER BY nom, prenom ASC LIMIT :start, :limit";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':start', $start, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // Rechercher un participant par email
    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    // Inscription d'un participant (depuis le formulaire public)
    public function register($nom, $prenom, $departement, $email, $mdp, $confirm_mdp, $sexe) {
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $role = "participant";

        $sql = $this->conn->prepare("INSERT INTO {$this->table} (nom, prenom, departement, email, motdepasse, confirm_mdp, role, sexe) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $sql->execute([$nom, $prenom, $departement, $email, $hash, $confirm_mdp, $role, $sexe]);
    }

    // Participer à un événement
    public function registerToEvent($id_cand, $id_event) {
        $sql = "INSERT INTO inscriptions (id_cand, id_event) VALUES (:id_cand, :id_event)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id_cand' => $id_cand,
            ':id_event' => $id_event
        ]);
    }

    // Vérifier si déjà inscrit à un événement
    public function isRegistered($id_cand, $id_event) {
        $sql = "SELECT COUNT(*) FROM inscriptions WHERE id_cand = :id_cand AND id_event = :id_event";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id_cand' => $id_cand,
            ':id_event' => $id_event
        ]);
        return $stmt->fetchColumn() > 0;
    }

    // Récupérer les événements auxquels participe le participant
    public function getMyEvents($id_cand) {
        $sql = "SELECT e.* FROM events e 
                JOIN inscriptions i ON e.id_event = i.id_event 
                WHERE i.id_cand = :id_cand 
                ORDER BY e.date_debut DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_cand' => $id_cand]);
        return $stmt->fetchAll();
    }

    // Ajouter un participant (depuis l'admin)
    public function create() {
        $hash = password_hash($this->motdepasse, PASSWORD_DEFAULT);
        $hash1 = password_hash($this->confirm_mdp, PASSWORD_DEFAULT);
        $this->role = 'participant';

        $sql = "INSERT INTO {$this->table} (nom, prenom, departement, email, motdepasse, confirm_mdp, role, sexe) 
                VALUES (:nom, :prenom, :departement, :email, :motdepasse, :confirm_mdp, :role, :sexe)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nom' => $this->nom,
            ':prenom' => $this->prenom,
            ':departement' => $this->departement,
            ':email' => $this->email,
            ':motdepasse' => $hash,
            ':confirm_mdp' => $hash1,
            ':role' => $this->role,
            ':sexe' => $this->sexe
        ]);
    }

    // Récupérer un participant par son ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id_cand = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Mettre à jour un participant
    public function update() {
        $sql = "UPDATE {$this->table} SET
                    nom         = :nom,
                    prenom      = :prenom,
                    departement = :departement,
                    email       = :email,
                    sexe        = :sexe
                WHERE id_cand  = :id_cand";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nom'         => $this->nom,
            ':prenom'      => $this->prenom,
            ':departement' => $this->departement,
            ':email'       => $this->email,
            ':sexe'        => $this->sexe,
            ':id_cand'     => $this->id_cand,
        ]);
    }

    // Supprimer un participant
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_cand = ?");
        return $stmt->execute([$id]);
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>
