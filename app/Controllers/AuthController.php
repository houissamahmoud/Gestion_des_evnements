<?php
require_once __DIR__ . '/../Models/Organisateur.php';
require_once __DIR__ . '/../Models/Participant.php';

// Contrôleur pour l'authentification (connexion, inscription, déconnexion)
class AuthController {
    private $organisateurModel;
    private $participantModel;

    public function __construct() {
        $this->organisateurModel = new Organisateur();
        $this->participantModel = new Participant();
    }

    // Afficher la page de connexion
    public function loginForm() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    // Traiter la connexion
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=login");
            exit;
        }
        
        $email = trim($_POST['email'] ?? '');
        $mdp = $_POST['mdp'] ?? '';

        try {
            // Vérifier d'abord dans les organisateurs
            $organisateur = $this->organisateurModel->findByEmail($email);

            if ($organisateur) {
                if (password_verify($mdp, $organisateur['motdepasse'])) {
                    if ($organisateur['role'] === 'admin') {
                        $_SESSION['admin'] = [
                            'id'          => $organisateur['id_org'],
                            'nom'         => $organisateur['nom'],
                            'prenom'      => $organisateur['prenom'],
                            'departement' => $organisateur['departement'],
                            'email'       => $organisateur['email'],
                            'role'        => 'admin'
                        ];
                        header("Location: index.php?action=dashboard");
                        exit;
                    } else {
                        $_SESSION['organisateur'] = [
                            'id'          => $organisateur['id_org'],
                            'nom'         => $organisateur['nom'],
                            'prenom'      => $organisateur['prenom'],
                            'departement' => $organisateur['departement'],
                            'email'       => $organisateur['email'],
                            'role'        => 'organisateur'
                        ];
                        header("Location: index.php?action=dashboard_organisateur");
                        exit;
                    }
                } else {
                    $_SESSION['error'] = "Mot de passe incorrect !";
                    $_SESSION['email_saisi'] = $email;
                    header("Location: index.php?action=login");
                    exit;
                }
            }

            // Vérifier dans les participants
            $participant = $this->participantModel->findByEmail($email);

            if ($participant) {
                if (password_verify($mdp, $participant['motdepasse'])) {
                    $_SESSION['participant'] = [
                        'id'          => $participant['id_cand'],
                        'nom'         => $participant['nom'],
                        'prenom'      => $participant['prenom'],
                        'departement' => $participant['departement'] ?? '',
                        'email'       => $participant['email'],
                        'role'        => 'participant'
                    ];
                    header("Location: index.php?action=dashboard_participant");
                    exit;
                } else {
                    $_SESSION['error'] = "Mot de passe incorrect !";
                    $_SESSION['email_saisi'] = $email;
                    header("Location: index.php?action=login");
                    exit;
                }
            }

            // Aucun utilisateur trouvé
            $_SESSION['error'] = "Aucun compte trouvé avec cet email !";
            $_SESSION['email_saisi'] = $email;
            header("Location: index.php?action=login");
            exit;

        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur de base de données : " . $e->getMessage();
            header("Location: index.php?action=login");
            exit;
        }
    }

    // Déconnexion
    public function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }

    // Afficher le formulaire d'inscription participant
    public function inscriptionParticipantForm() {
        require_once __DIR__ . '/../Views/auth/inscription_participants.php';
    }

    // Traiter l'inscription participant
    public function inscriptionParticipant() {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $departement = $_POST['departement'];
        $mdp = $_POST['mdp'];
        $confirm_mdp = $_POST['confirm_mdp'];
        $sexe = $_POST['sexe'];

        if (strlen($mdp) < 6) {
            $_SESSION['error'] = "Le mot de passe doit contenir au moins 6 caractères.";
            header("Location: index.php?action=inscription_participants");
            exit;
        }

        $this->participantModel->register($nom, $prenom, $departement, $email, $mdp, $confirm_mdp, $sexe);
        header("Location: index.php?action=succes_inscription");
        exit;
    }

    // Afficher le formulaire d'inscription organisateur
    public function inscriptionOrganisateurForm() {
        require_once __DIR__ . '/../Views/auth/inscription_organisateurs.php';
    }

    // Traiter l'inscription organisateur
    public function inscriptionOrganisateur() {
        $nom_club = $_POST['nom_club'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $departement = $_POST['departement'];
        $mdp = $_POST['mdp'];
        $confirm_mdp = $_POST['confirm_mdp'];
        $sexe = $_POST['sexe'];

        if (strlen($mdp) < 6) {
            $_SESSION['error'] = "Le mot de passe doit contenir au moins 6 caractères.";
            header("Location: index.php?action=inscription_organisateurs");
            exit;
        }

        $this->organisateurModel->register($nom_club, $nom, $prenom, $departement, $email, $mdp, $confirm_mdp, $sexe);
        header("Location: index.php?action=succes_inscription");
        exit;
    }

    // Page de succès d'inscription
    public function succesInscription() {
        require_once __DIR__ . '/../Views/auth/succes_inscription.php';
    }
}
?>
