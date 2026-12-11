<?php $currentPage = 'organisateurs'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'organisateur - ISET Kélibia</title>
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
                    <h1><i class="fas fa-user-tie"></i> Détails de l'organisateur</h1>
                    <a href="index.php?action=organisateurs" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
                </div>
                <div class="form-group"><label><strong>Nom du club :</strong></label><p><?php echo htmlspecialchars($organisateur['nom_club']); ?></p></div>
                <div class="form-group"><label><strong>Nom :</strong></label><p><?php echo htmlspecialchars($organisateur['nom']); ?></p></div>
                <div class="form-group"><label><strong>Prénom :</strong></label><p><?php echo htmlspecialchars($organisateur['prenom']); ?></p></div>
                <div class="form-group"><label><strong>Département :</strong></label><p><?php echo htmlspecialchars($organisateur['departement']); ?></p></div>
                <div class="form-group"><label><strong>Email :</strong></label><p><?php echo htmlspecialchars($organisateur['email']); ?></p></div>
                <div class="form-group"><label><strong>Sexe :</strong></label><p><?php echo htmlspecialchars($organisateur['sexe']); ?></p></div>
                <div class="form-group"><label><strong>Rôle :</strong></label><p><?php echo htmlspecialchars($organisateur['role']); ?></p></div>
            </div>
        </main>
    </div>
</body>
</html>