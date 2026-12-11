<?php
require_once __DIR__ . '/../Models/Event.php';

// Contrôleur pour le tableau de bord organisateur
class DashboardOrganisationController {
    private $eventModel;


    public function __construct() {
        $this->eventModel = new Event();

    }

    // Afficher le tableau de bord
    public function index() {
        $this->checkorganisateur();

        // Récupérer le nom complet de l'organisateur connecté
        $nom = $_SESSION['organisateur']['prenom'] . ' ' . $_SESSION['organisateur']['nom'];

        try {
            $total_events  = $this->eventModel->countByOrganisateur($nom);
            $recent_events = $this->eventModel->getRecentByOrganisateur($nom, 3);
            $types         = $this->eventModel->getTypeStatsByOrganisateur($nom);
        } catch (PDOException $e) {
            $total_events  = 0;
            $recent_events = [];
            $types         = [];
        }

        require_once __DIR__ . '/../Views/organisateur/dashboard_organisateur.php';
    }

    public function events() {
    $this->checkorganisateur();

    $nom = $_SESSION['organisateur']['prenom'] . ' ' . $_SESSION['organisateur']['nom'];
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $limit = 8;
    $page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $start = ($page - 1) * $limit;

    $totalRows  = $this->eventModel->countByOrganisateurFiltered($nom, $search);
    $totalPages = ceil($totalRows / $limit);
    $events     = $this->eventModel->getAllByOrganisateur($nom, $search, $start, $limit);

    require_once __DIR__ . '/../Views/organisateur/events_organisateur.php';
}
    public function createForm() {
    $this->checkorganisateur();
    require_once __DIR__ . '/../Views/organisateur/events_add_organisateur.php';
}

public function create() {
    $this->checkorganisateur();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?action=org_event_add');
        exit();
    }

    $nom = $_SESSION['organisateur']['prenom'] . ' ' . $_SESSION['organisateur']['nom'];

    $this->eventModel->titre        = $_POST['titre'];
    $this->eventModel->description  = $_POST['description'];
    $this->eventModel->date_debut   = $_POST['date_debut'];
    $this->eventModel->date_fin     = $_POST['date_fin'];
    $this->eventModel->lieu         = $_POST['lieu'];
    $this->eventModel->organisateur = $nom;   // auto depuis la session
    $this->eventModel->type_event   = $_POST['type_event'];
    $this->eventModel->capacite_max = $_POST['capacite_max'];

    try {
        if ($this->eventModel->create()) {
            header('Location: index.php?action=succes_events_organisateur');
        } else {
            header('Location: index.php?action=org_event_add&error=db');
        }
    } catch (PDOException $e) {
        header('Location: index.php?action=org_event_add&error=db');
    }
    exit();
}

// --- VOIR DÉTAILS ---
public function details() {
    $this->checkorganisateur();

    $id    = $_GET['id'] ?? null;
    $event = $this->eventModel->getById($id);

    // Sécurité : vérifier que l'événement appartient à cet organisateur
    $nom = $_SESSION['organisateur']['prenom'] . ' ' . $_SESSION['organisateur']['nom'];
    if (!$event || $event['organisateur'] !== $nom) {
        header('Location: index.php?action=events_organisateur');
        exit;
    }

    require_once __DIR__ . '/../Views/organisateur/events_details_organisateur.php';
}

// --- MODIFIER (formulaire) ---
public function editForm() {
    $this->checkorganisateur();

    $id    = $_GET['id'] ?? null;
    $event = $this->eventModel->getById($id);

    $nom = $_SESSION['organisateur']['prenom'] . ' ' . $_SESSION['organisateur']['nom'];
    if (!$event || $event['organisateur'] !== $nom) {
        header('Location: index.php?action=events_organisateur');
        exit;
    }

    require_once __DIR__ . '/../Views/organisateur/events_edit_organisateur.php';
}

// --- MODIFIER (traitement) ---
public function update() {
    $this->checkorganisateur();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?action=events_organisateur');
        exit();
    }

    $id    = $_POST['id_event'];
    $event = $this->eventModel->getById($id);

    // Sécurité : vérifier que l'événement appartient à cet organisateur
    $nom = $_SESSION['organisateur']['prenom'] . ' ' . $_SESSION['organisateur']['nom'];
    if (!$event || $event['organisateur'] !== $nom) {
        header('Location: index.php?action=events_organisateur');
        exit;
    }

    $this->eventModel->id_event     = $id;
    $this->eventModel->titre        = $_POST['titre'];
    $this->eventModel->description  = $_POST['description'];
    $this->eventModel->date_debut   = $_POST['date_debut'];
    $this->eventModel->date_fin     = $_POST['date_fin'];
    $this->eventModel->lieu         = $_POST['lieu'];
    $this->eventModel->type_event   = $_POST['type_event'];
    $this->eventModel->capacite_max = $_POST['capacite_max'];

    try {
        if ($this->eventModel->update()) {
            header('Location: index.php?action=events_organisateur&success=updated');
        } else {
            header('Location: index.php?action=org_event_edit&id=' . $id . '&error=db');
        }
    } catch (PDOException $e) {
        header('Location: index.php?action=org_event_edit&id=' . $id . '&error=db');
    }
    exit();
}

// --- SUPPRIMER ---
public function delete() {
    $this->checkorganisateur();

    $id    = $_GET['id_event'] ?? null;
    $event = $this->eventModel->getById($id);

    // Sécurité : vérifier que l'événement appartient à cet organisateur
    $nom = $_SESSION['organisateur']['prenom'] . ' ' . $_SESSION['organisateur']['nom'];
    if (!$event || $event['organisateur'] !== $nom) {
        header('Location: index.php?action=events_organisateur');
        exit;
    }

    $this->eventModel->delete($id);
    header('Location: index.php?action=events_organisateur&success=deleted');
    exit;
}

    public function participants() {
        $this->checkorganisateur();
        $id = $_GET['id'] ?? null;
        $event = $this->eventModel->getById($id);

        $nom = $_SESSION['organisateur']['prenom'] . ' ' . $_SESSION['organisateur']['nom'];
        if (!$event || $event['organisateur'] !== $nom) {
            header('Location: index.php?action=events_organisateur');
            exit;
        }

        $participants = $this->eventModel->getParticipantsByEvent($id);
        require_once __DIR__ . '/../Views/organisateur/participants_event_organisateur.php';
    }
    private function checkorganisateur() {
        if (!isset($_SESSION['organisateur'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }
    public function succes() {
    $this->checkorganisateur();
    require_once __DIR__ . '/../Views/organisateur/succes_events_organisateur.php';
}


}
?>
