<?php
require_once __DIR__ . '/../Models/Organisateur.php';

// Contrôleur pour la gestion des organisateurs (admin)
class OrganisateurController {
    private $organisateurModel;

    public function __construct() {
        $this->organisateurModel = new Organisateur();
    }

    // Lister les organisateurs avec pagination et filtres
    public function index() {
        $this->checkAdmin();

        $searchNom = isset($_GET['searchNom']) ? $_GET['searchNom'] : '';
        $searchPrenom = isset($_GET['searchPrenom']) ? $_GET['searchPrenom'] : '';
        $searchEmail = isset($_GET['searchEmail']) ? $_GET['searchEmail'] : '';

        $limit = 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $start = ($page - 1) * $limit;

        $whereConditions = [];
        $params = [];

        if (!empty($searchNom)) {
            $whereConditions[] = "nom LIKE :nom";
            $params[':nom'] = "%$searchNom%";
        }
        if (!empty($searchPrenom)) {
            $whereConditions[] = "prenom LIKE :prenom";
            $params[':prenom'] = "%$searchPrenom%";
        }
        if (!empty($searchEmail)) {
            $whereConditions[] = "email LIKE :email";
            $params[':email'] = "%$searchEmail%";
        }

        $whereClause = '';
        if (!empty($whereConditions)) {
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
        }

        $totalRows = $this->organisateurModel->countFiltered($whereClause, $params);
        $totalPages = ceil($totalRows / $limit);
        $stmt = $this->organisateurModel->getAllPaginated($whereClause, $params, $start, $limit);

        require_once __DIR__ . '/../Views/admin/organisateurs_list.php';
    }

    // Formulaire d'ajout
    public function createForm() {
        $this->checkAdmin();
        require_once __DIR__ . '/../Views/admin/organisateurs_add.php';
    }

    // Traiter l'ajout
    public function create() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=organisateurs_add');
            exit();
        }

        $this->organisateurModel->nom_club = $_POST['nom_club'];
        $this->organisateurModel->nom = $_POST['nom'];
        $this->organisateurModel->prenom = $_POST['prenom'];
        $this->organisateurModel->departement = $_POST['departement'];
        $this->organisateurModel->email = $_POST['email'];
        $this->organisateurModel->motdepasse = $_POST['motdepasse'];
        $this->organisateurModel->confirm_mdp = $_POST['confirm_mdp'];
        $this->organisateurModel->sexe = $_POST['sexe'];

        try {
            if ($this->organisateurModel->create()) {
                header('Location: index.php?action=succes_organisateur');
            } else {
                header('Location: index.php?action=organisateurs_add&error=db');
            }
        } catch (PDOException $e) {
            header('Location: index.php?action=organisateurs_add&error=db');
        }
        exit();
    }

    // Afficher les détails d'un organisateur
public function details() {
    $this->checkAdmin();

    if (!isset($_GET['id'])) {
        header('Location: index.php?action=organisateurs');
        exit;
    }

    $organisateur = $this->organisateurModel->getById($_GET['id']);
    if (!$organisateur) {
        header('Location: index.php?action=organisateurs');
        exit;
    }

    require_once __DIR__ . '/../Views/admin/organisateurs_details.php';
}

// Afficher le formulaire de modification
public function modifyForm() {
    $this->checkAdmin();

    if (!isset($_GET['id'])) {
        header('Location: index.php?action=organisateurs');
        exit;
    }

    $organisateur = $this->organisateurModel->getById($_GET['id']);
    if (!$organisateur) {
        header('Location: index.php?action=organisateurs');
        exit;
    }

    require_once __DIR__ . '/../Views/admin/organisateurs_edit.php';
}

// Traiter la modification
public function modify() {
    $this->checkAdmin();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?action=organisateurs');
        exit();
    }

    $this->organisateurModel->id_org      = $_POST['id_org'];
    $this->organisateurModel->nom_club    = $_POST['nom_club'];
    $this->organisateurModel->nom         = $_POST['nom'];
    $this->organisateurModel->prenom      = $_POST['prenom'];
    $this->organisateurModel->departement = $_POST['departement'];
    $this->organisateurModel->email       = $_POST['email'];
    $this->organisateurModel->sexe        = $_POST['sexe'];

    try {
        if ($this->organisateurModel->update()) {
            header('Location: index.php?action=organisateurs');
        } else {
            header('Location: index.php?action=organisateurs_modify&id=' . $this->organisateurModel->id_org . '&error=db');
        }
    } catch (PDOException $e) {
        header('Location: index.php?action=organisateurs_modify&id=' . $this->organisateurModel->id_org . '&error=db');
    }
    exit();
}

    // Page de succès
    public function succes() {
        $this->checkAdmin();
        require_once __DIR__ . '/../Views/admin/succes_organisateur.php';
    }

    // Supprimer un organisateur
    public function delete() {
        $this->checkAdmin();
        $id = $_GET['id'];
        $this->organisateurModel->delete($id);
        header("Location: index.php?action=organisateurs");
        exit;
    }

    private function checkAdmin() {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }
}
?>
