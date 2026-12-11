<?php $currentPage = 'events'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'événement - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/index_admin.css">
    <link rel="stylesheet" href="css/form_admin.css">
</head>
<body>
    <div class="dashboard-container">
        <?php require_once __DIR__ . '/sidebar.php'; ?>
        <main class="main-content">
            <div class="container form-container">
                <div class="header">
                    <h1><i class="fas fa-calendar-alt"></i> Détails de l'événement</h1>
                    <a href="index.php?action=events" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
                </div>
                <div class="form-group"><label><strong>Organisateur :</strong></label><p><?php echo htmlspecialchars($event['organisateur']); ?></p></div>
                <div class="form-group"><label><strong>Titre :</strong></label><p><?php echo htmlspecialchars($event['titre']); ?></p></div>
                <div class="form-group"><label><strong>Description :</strong></label><p><?php echo htmlspecialchars($event['description']); ?></p></div>
                <div class="form-group"><label><strong>Date de début :</strong></label><p><?php echo $event['date_debut']; ?></p></div>
                <div class="form-group"><label><strong>Date de fin :</strong></label><p><?php echo $event['date_fin']; ?></p></div>
                <div class="form-group"><label><strong>Lieu :</strong></label><p><?php echo htmlspecialchars($event['lieu']); ?></p></div>
                <div class="form-group"><label><strong>Type d'événement :</strong></label><p><?php echo htmlspecialchars($event['type_event']); ?></p></div>
                <div class="form-group"><label><strong>Capacité maximale :</strong></label><p><?php echo $event['capacite_max']; ?></p></div>
            </div>
        </main>
    </div>
</body>
</html>
