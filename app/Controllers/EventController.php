<?php
require_once __DIR__ . '/../Models/Event.php';

// Contrôleur pour la gestion des événements
class EventController {
    private $eventModel;

    public function __construct() {
        $this->eventModel = new Event();
    }

    // Lister les événements avec pagination et filtres
    public function index() {
        $this->checkAdmin();

        $searchTitre = isset($_GET['searchTitre']) ? $_GET['searchTitre'] : '';
        $searchOrganisateur = isset($_GET['searchOrganisateur']) ? $_GET['searchOrganisateur'] : '';
        $filterType = isset($_GET['filterType']) ? $_GET['filterType'] : '';

        $limit = 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $start = ($page - 1) * $limit;

        // Construire les conditions de filtrage
        $whereConditions = [];
        $params = [];

        if (!empty($searchTitre)) {
            $whereConditions[] = "titre LIKE :titre";
            $params[':titre'] = "%$searchTitre%";
        }
        if (!empty($searchOrganisateur)) {
            $whereConditions[] = "organisateur LIKE :organisateur";
            $params[':organisateur'] = "%$searchOrganisateur%";
        }
        if (!empty($filterType)) {
            $whereConditions[] = "type_event = :type";
            $params[':type'] = $filterType;
        }

        $whereClause = '';
        if (!empty($whereConditions)) {
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
        }

        $totalRows = $this->eventModel->countFiltered($whereClause, $params);
        $totalPages = ceil($totalRows / $limit);
        $stmt = $this->eventModel->getAllPaginated($whereClause, $params, $start, $limit);

        require_once __DIR__ . '/../Views/admin/events_list.php';
    }

    // Afficher le formulaire d'ajout
    public function createForm() {
        $this->checkAdmin();
        require_once __DIR__ . '/../Views/admin/events_add.php';
    }

    // Traiter l'ajout d'un événement
    public function create() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=events_add');
            exit();
        }

        $this->eventModel->titre = $_POST['titre'];
        $this->eventModel->description = $_POST['description'];
        $this->eventModel->date_debut = $_POST['date_debut'];
        $this->eventModel->date_fin = $_POST['date_fin'];
        $this->eventModel->lieu = $_POST['lieu'];
        $this->eventModel->organisateur = $_POST['organisateur'];
        $this->eventModel->type_event = $_POST['type_event'];
        $this->eventModel->capacite_max = $_POST['capacite_max'];

        try {
            if ($this->eventModel->create()) {
                header('Location: index.php?action=succes_events');
            } else {
                header('Location: index.php?action=events_add&error=db');
            }
        } catch (PDOException $e) {
            header('Location: index.php?action=events_add&error=db');
        }
        exit();
    }

    // Afficher les détails d'un événement
    public function details() {
        $this->checkAdmin();

        $id = $_GET['id'];
        $event = $this->eventModel->getById($id);

        require_once __DIR__ . '/../Views/admin/events_details.php';
    }

    // Afficher le formulaire de modification
    public function modifyForm() {
    $this->checkAdmin();

    $id = isset($_GET['id_event']) ? $_GET['id_event']
        : (isset($_GET['id']) ? $_GET['id'] : null);

    if (!$id) {
        header('Location: index.php?action=events');
        exit;
    }

    $event = $this->eventModel->getById($id);
    if (!$event) {
        header('Location: index.php?action=events');
        exit;
    }
    require_once __DIR__ . '/../Views/admin/events_edit.php';
}

    // Traiter la modification d'un événement
    public function modify() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=events');
            exit();
        }

        $this->eventModel->id_event    = $_POST['id_event'];
        $this->eventModel->titre       = $_POST['titre'];
        $this->eventModel->description = $_POST['description'];
        $this->eventModel->date_debut  = $_POST['date_debut'];
        $this->eventModel->date_fin    = $_POST['date_fin'];
        $this->eventModel->lieu        = $_POST['lieu'];
        $this->eventModel->organisateur= $_POST['organisateur'];
        $this->eventModel->type_event  = $_POST['type_event'];
        $this->eventModel->capacite_max= $_POST['capacite_max'];

        try {
            if ($this->eventModel->update()) {
                header('Location: index.php?action=events');
                } else {
                header('Location: index.php?action=events_modify&id_event=' . $this->eventModel->id_event . '&error=db');
            }
        } catch (PDOException $e) {
            header('Location: index.php?action=events_modify&id_event=' . $this->eventModel->id_event . '&error=db');
        }
        exit();
    }

    // Supprimer un événement
    public function delete() {
        $this->checkAdmin();

        $id = $_GET['id_event'];
        $this->eventModel->delete($id);
        header("Location: index.php?action=events");
        exit;
    }

    // Page de succès après ajout
    public function succes() {
        $this->checkAdmin();
        require_once __DIR__ . '/../Views/admin/succes_events.php';
    }

    // Vérifier que l'utilisateur est admin
    private function checkAdmin() {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }
}
?>
