<?php
require_once __DIR__ . '/../Models/Event.php';
require_once __DIR__ . '/../Models/Participant.php';
require_once __DIR__ . '/../Models/Organisateur.php';

// Contrôleur pour le tableau de bord administrateur
class DashboardController {
    private $eventModel;
    private $participantModel;
    private $organisateurModel;

    public function __construct() {
        $this->eventModel = new Event();
        $this->participantModel = new Participant();
        $this->organisateurModel = new Organisateur();
    }

    // Afficher le tableau de bord
    public function index() {
        // Vérifier l'authentification admin
        $this->checkAdmin();

        try {
            $total_events = $this->eventModel->count();
            $total_participants = $this->participantModel->count();
            $total_organisateurs = $this->organisateurModel->count();
            $total_inscription = $total_participants + $total_organisateurs;
            $recent_events = $this->eventModel->getRecent(3);
            $types = $this->eventModel->getTypeStats();
        } catch (PDOException $e) {
            $total_events = 0;
            $total_participants = 0;
            $total_organisateurs = 0;
            $total_inscription = 0;
            $recent_events = [];
            $types = [];
        }

        require_once __DIR__ . '/../Views/admin/dashboard.php';
    }

    // Vérifier que l'utilisateur est un admin
    private function checkAdmin() {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }
}
?>
