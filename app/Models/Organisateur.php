<?php
require_once __DIR__ . '/../../config/Database.php';

// Modèle pour la gestion des organisateurs
class Organisateur {
    private $conn;
    private $table = 'organisateurs';

    // Propriétés
    public $id_org;
    public $nom_club;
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

    // Compter le nombre total d'organisateurs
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

    // Récupérer les organisateurs avec pagination et filtres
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

    // Rechercher un organisateur par email
    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    // Inscription d'un organisateur (depuis le formulaire public)
    public function register($nom_club, $nom, $prenom, $departement, $email, $mdp, $confirm_mdp, $sexe) {
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $hash1 = password_hash($confirm_mdp, PASSWORD_DEFAULT);
        $role = "organisateur";

        $sql = $this->conn->prepare("INSERT INTO {$this->table} (nom_club, nom, prenom, departement, email, motdepasse, confirm_mdp, role, sexe) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $sql->execute([$nom_club, $nom, $prenom, $departement, $email, $hash, $hash1, $role, $sexe]);
    }

    // Ajouter un organisateur (depuis l'admin)
    public function create() {
        $hash = password_hash($this->motdepasse, PASSWORD_DEFAULT);
        $hash1 = password_hash($this->confirm_mdp, PASSWORD_DEFAULT);
        $this->role = 'organisateur';

        $sql = "INSERT INTO {$this->table} (nom_club, nom, prenom, departement, email, motdepasse, confirm_mdp, role, sexe) 
                VALUES (:nom_club, :nom, :prenom, :departement, :email, :motdepasse, :confirm_mdp, :role, :sexe)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nom_club' => $this->nom_club,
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

    // Supprimer un organisateur
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_org = ?");
        return $stmt->execute([$id]);
    }
    public function getById($id) {
    $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id_org = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Modifier un organisateur
public function update() {
    $sql = "UPDATE {$this->table} SET 
                nom_club = :nom_club,
                nom = :nom,
                prenom = :prenom,
                departement = :departement,
                email = :email,
                sexe = :sexe
            WHERE id_org = :id_org";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        ':nom_club'    => $this->nom_club,
        ':nom'         => $this->nom,
        ':prenom'      => $this->prenom,
        ':departement' => $this->departement,
        ':email'       => $this->email,
        ':sexe'        => $this->sexe,
        ':id_org'      => $this->id_org
    ]);
}

    public function getConnection() {
        return $this->conn;
    }
}
?>
