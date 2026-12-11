<?php
ob_start();


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Charger les contrôleurs
require_once __DIR__ . '/app/Controllers/AuthController.php';
require_once __DIR__ . '/app/Controllers/DashboardController.php';
require_once __DIR__ . '/app/Controllers/EventController.php';
require_once __DIR__ . '/app/Controllers/ParticipantController.php';
require_once __DIR__ . '/app/Controllers/OrganisateurController.php';
require_once __DIR__ . '/app/Controllers/DashboardOrganisationController.php';


// Récupérer l'action demandée
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Routage des actions vers les contrôleurs
switch ($action) {

    case 'login':
        $controller = new AuthController();
        $controller->loginForm();
        break;

    case 'login_traitement':
        $controller = new AuthController();
        $controller->login();
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'inscription_participants':
        $controller = new AuthController();
        $controller->inscriptionParticipantForm();
        break;

    case 'inscription_participants_traitement':
        $controller = new AuthController();
        $controller->inscriptionParticipant();
        break;

    case 'inscription_organisateurs':
        $controller = new AuthController();
        $controller->inscriptionOrganisateurForm();
        break;

    case 'inscription_organisateurs_traitement':
        $controller = new AuthController();
        $controller->inscriptionOrganisateur();
        break;

    case 'succes_inscription':
        $controller = new AuthController();
        $controller->succesInscription();
        break;


    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'dashboard_organisateur':
        $controller = new DashboardOrganisationController();
        $controller->index();
        break;

    case 'dashboard_participant':
        $controller = new ParticipantController();
        $controller->dashboard();
        break;
        
    case 'events_participant':
        $controller = new ParticipantController();
        $controller->listEvents();
        break;

    case 'participer':
        $controller = new ParticipantController();
        $controller->participer();
        break;


    case 'events':
        $controller = new EventController();
        $controller->index();
        break;

    case 'events_add':
        $controller = new EventController();
        $controller->createForm();
        break;

    case 'events_create':
        $controller = new EventController();
        $controller->create();
        break;

    case 'events_details':
        $controller = new EventController();
        $controller->details();
        break;

    case 'events_modify':
        $controller = new EventController();
        $controller->modifyForm();
        break;

    case 'events_update':
        $controller = new EventController();
        $controller->modify();
        break;

    case 'events_delete':
        $controller = new EventController();
        $controller->delete();
        break;

    case 'succes_events':
        $controller = new EventController();
        $controller->succes();
        break;

    case 'participants':
        $controller = new ParticipantController();
        $controller->index();
        break;

    case 'participants_add':
        $controller = new ParticipantController();
        $controller->createForm();
        break;

    case 'participants_create':
        $controller = new ParticipantController();
        $controller->create();
        break;

    case 'participants_details':
        $controller = new ParticipantController();
        $controller->details();
        break;

    case 'participants_modify':
        $controller = new ParticipantController();
        $controller->modifyForm();
        break;

    case 'participants_update':
        $controller = new ParticipantController();
        $controller->modify();
        break;

    case 'participants_delete':
        $controller = new ParticipantController();
        $controller->delete();
        break;

    case 'succes_participant':
        $controller = new ParticipantController();
        $controller->succes();
        break;

    case 'organisateurs':
        $controller = new OrganisateurController();
        $controller->index();
        break;

    case 'organisateurs_add':
        $controller = new OrganisateurController();
        $controller->createForm();
        break;

    case 'organisateurs_create':
        $controller = new OrganisateurController();
        $controller->create();
        break;

    case 'organisateurs_delete':
        $controller = new OrganisateurController();
        $controller->delete();
        break;

    case 'organisateurs_details':
        $controller = new OrganisateurController();
        $controller->details();
        break;

    case 'organisateurs_modify':
        $controller = new OrganisateurController();
        $controller->modifyForm();
        break;

    case 'organisateurs_update':
        $controller = new OrganisateurController();
        $controller->modify();
        break;

    case 'succes_organisateur':
        $controller = new OrganisateurController();
        $controller->succes();
        break;

    case 'events_organisateur':
        $controller = new DashboardOrganisationController();
        $controller->events();
        break;

    case 'org_event_add':
        $controller = new DashboardOrganisationController();
        $controller->createForm();
        break;

    case 'org_event_create':
        $controller = new DashboardOrganisationController();
        $controller->create();
        break;

    case 'org_event_details':
        $controller = new DashboardOrganisationController();
        $controller->details();
        break;

    case 'org_event_edit':
        $controller = new DashboardOrganisationController();
        $controller->editForm();
        break;

    case 'org_event_update':
        $controller = new DashboardOrganisationController();
        $controller->update();
        break;

    case 'org_event_delete':
        $controller = new DashboardOrganisationController();
        $controller->delete();
        break;

    case 'succes_events_organisateur':
        $controller = new DashboardOrganisationController();
        $controller->succes();
        break;

    case 'org_event_participants':
        $controller = new DashboardOrganisationController();
        $controller->participants();
        break;



    default:
        $controller = new AuthController();
        $controller->loginForm();
        break;
}
?>
