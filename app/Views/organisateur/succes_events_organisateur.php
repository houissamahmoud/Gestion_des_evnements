<?php
// Vérification de session organisateur
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['organisateur'])) {
    header("Location: index.php?action=login");
    exit;
}
$currentPage = 'events'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Succès - Événement ajouté - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/succes_events.css">
</head>
<body>
    <?php require_once __DIR__ . '/sidebar_organisateur.php'; ?>
    <main class="main-content">
        <div class="success-container">
            <div class="success-icon"><i class="fas fa-check"></i></div>
            <h1>Succès !</h1>
            <div class="success-message">L'événement a été ajouté avec succès</div>
            <div class="action-buttons">
                <a href="index.php?action=events_organisateur" class="btn btn-primary">Voir les événements</a>
                <a href="index.php?action=org_event_add" class="btn btn-secondary">Ajouter un autre</a>
            </div>
        </div>
    </main>
</body>
</html>
