<?php
require_once __DIR__ . '/../Models/Participant.php';

// Contrôleur pour la gestion des participants (admin)
class ParticipantController {
    private $participantModel;

    public function __construct() {
        $this->participantModel = new Participant();
    }

    // Lister les participants avec pagination et filtres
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

        $totalRows = $this->participantModel->countFiltered($whereClause, $params);
        $totalPages = ceil($totalRows / $limit);
        $stmt = $this->participantModel->getAllPaginated($whereClause, $params, $start, $limit);

        require_once __DIR__ . '/../Views/admin/participants_list.php';
    }

    // Formulaire d'ajout
    public function createForm() {
        $this->checkAdmin();
        require_once __DIR__ . '/../Views/admin/participants_add.php';
    }

    // Traiter l'ajout
    public function create() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=participants_add');
            exit();
        }

        $this->participantModel->nom = $_POST['nom'];
        $this->participantModel->prenom = $_POST['prenom'];
        $this->participantModel->departement = $_POST['departement'];
        $this->participantModel->email = $_POST['email'];
        $this->participantModel->motdepasse = $_POST['motdepasse'];
        $this->participantModel->confirm_mdp = $_POST['confirm_mdp'];
        $this->participantModel->sexe = $_POST['sexe'];

        try {
            if ($this->participantModel->create()) {
                header('Location: index.php?action=succes_participant');
            } else {
                header('Location: index.php?action=participants_add&error=db');
            }
        } catch (PDOException $e) {
            header('Location: index.php?action=participants_add&error=db');
        }
        exit();
    }

    // Afficher les détails d'un participant
    public function details() {
        $this->checkAdmin();
        $id = $_GET['id'];
        $participant = $this->participantModel->getById($id);
        if (!$participant) {
            header('Location: index.php?action=participants');
            exit;
        }
        require_once __DIR__ . '/../Views/admin/participants_details.php';
    }

    // Afficher le formulaire de modification
    public function modifyForm() {
        $this->checkAdmin();
        $id = $_GET['id'];
        $participant = $this->participantModel->getById($id);
        if (!$participant) {
            header('Location: index.php?action=participants');
            exit;
        }
        require_once __DIR__ . '/../Views/admin/participants_edit.php';
    }

    // Traiter la modification
    public function modify() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=participants');
            exit();
        }

        $this->participantModel->id_cand     = $_POST['id_cand'];
        $this->participantModel->nom         = $_POST['nom'];
        $this->participantModel->prenom      = $_POST['prenom'];
        $this->participantModel->departement = $_POST['departement'];
        $this->participantModel->email       = $_POST['email'];
        $this->participantModel->sexe        = $_POST['sexe'];

        try {
            if ($this->participantModel->update()) {
                header('Location: index.php?action=participants');
            } else {
                header('Location: index.php?action=participants_modify&id=' . $this->participantModel->id_cand . '&error=db');
            }
        } catch (PDOException $e) {
            header('Location: index.php?action=participants_modify&id=' . $this->participantModel->id_cand . '&error=db');
        }
        exit();
    }

    // Page de succès
    public function succes() {
        $this->checkAdmin();
        require_once __DIR__ . '/../Views/admin/succes_participant.php';
    }

    // Supprimer un participant
    public function delete() {
        $this->checkAdmin();
        $id = $_GET['id'];
        $this->participantModel->delete($id);
        header("Location: index.php?action=participants");
        exit;
    }

    // --- PARTIE PARTICIPANT ---

    // Tableau de bord du participant
    public function dashboard() {
        $this->checkParticipant();
        
        $id_cand = $_SESSION['participant']['id'];
        $myEvents = $this->participantModel->getMyEvents($id_cand);
        
        $eventModel = new Event();
        $recentEvents = $eventModel->getRecent(6); // Quelques événements suggérés
        
        require_once __DIR__ . '/../Views/participant/dashboard.php';
    }

    // Liste des événements pour les participants
    public function listEvents() {
        $this->checkParticipant();

        $eventModel = new Event();
        
        $searchTitre = $_GET['searchTitre'] ?? '';
        $filterType = $_GET['filterType'] ?? '';

        $limit = 9;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $start = ($page - 1) * $limit;

        $whereConditions = [];
        $params = [];

        if (!empty($searchTitre)) {
            $whereConditions[] = "titre LIKE :titre";
            $params[':titre'] = "%$searchTitre%";
        }
        if (!empty($filterType)) {
            $whereConditions[] = "type_event = :type";
            $params[':type'] = $filterType;
        }

        $whereClause = '';
        if (!empty($whereConditions)) {
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
        }

        $totalRows = $eventModel->countFiltered($whereClause, $params);
        $totalPages = ceil($totalRows / $limit);
        $events = $eventModel->getAllPaginated($whereClause, $params, $start, $limit)->fetchAll();

        // Pour chaque événement, vérifier si l'utilisateur est déjà inscrit
        $id_cand = $_SESSION['participant']['id'];
        foreach ($events as &$event) {
            $event['is_registered'] = $this->participantModel->isRegistered($id_cand, $event['id_event']);
        }

        require_once __DIR__ . '/../Views/participant/events_list.php';
    }

    // S'inscrire à un événement
    public function participer() {
        $this->checkParticipant();
        
        $id_event = $_GET['id_event'] ?? null;
        $id_cand = $_SESSION['participant']['id'];

        if ($id_event) {
            try {
                if (!$this->participantModel->isRegistered($id_cand, $id_event)) {
                    $this->participantModel->registerToEvent($id_cand, $id_event);
                    $_SESSION['success'] = "Inscription réussie !";
                } else {
                    $_SESSION['info'] = "Vous êtes déjà inscrit à cet événement.";
                }
            } catch (Exception $e) {
                $_SESSION['error'] = "Une erreur est survenue lors de l'inscription.";
            }
        }

        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }

    private function checkAdmin() {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    private function checkParticipant() {
        if (!isset($_SESSION['participant'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }
}
?>
