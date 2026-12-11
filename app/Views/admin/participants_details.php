<?php $currentPage = 'participants'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du participant - ISET Kélibia</title>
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
                    <h1><i class="fas fa-user"></i> Détails du participant</h1>
                    <div>
                        <a href="index.php?action=participants" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
                    </div>
                </div>
                <?php if (isset($_GET['updated'])): ?>
                    <div class="alert alert-success" style="background:#d4edda;color:#155724;padding:10px 16px;border-radius:6px;margin-bottom:16px;">
                        Participant mis à jour avec succès.
                    </div>
                <?php endif; ?>
                <div class="form-group"><label><strong>Nom :</strong></label><p><?php echo htmlspecialchars($participant['nom']); ?></p></div>
                <div class="form-group"><label><strong>Prénom :</strong></label><p><?php echo htmlspecialchars($participant['prenom']); ?></p></div>
                <div class="form-group"><label><strong>Département :</strong></label><p><?php echo htmlspecialchars($participant['departement']); ?></p></div>
                <div class="form-group"><label><strong>Email :</strong></label><p><?php echo htmlspecialchars($participant['email']); ?></p></div>
                <div class="form-group"><label><strong>Sexe :</strong></label><p><?php echo htmlspecialchars($participant['sexe']); ?></p></div>
                <div class="form-group"><label><strong>Rôle :</strong></label><p><?php echo htmlspecialchars($participant['role']); ?></p></div>
            </div>
        </main>
    </div>
</body>
</html>
