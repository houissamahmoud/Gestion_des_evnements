<?php $currentPage = 'organisateurs'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'organisateur - ISET Kélibia</title>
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
                    <h1><i class="fas fa-user-edit"></i> Modifier l'organisateur</h1>
                    <a href="index.php?action=organisateurs" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
                </div>
 
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">Une erreur est survenue. Veuillez réessayer.</div>
                <?php endif; ?>
 
                <form action="index.php?action=organisateurs_update" method="POST">
                    <input type="hidden" name="id_org" value="<?php echo htmlspecialchars($organisateur['id_org']); ?>">
 
                    <div class="form-group">
                        <label>Nom du club <span>*</span></label>
                        <input type="text" name="nom_club" value="<?php echo htmlspecialchars($organisateur['nom_club']); ?>" required>
                    </div>
 
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nom <span>*</span></label>
                            <input type="text" name="nom" value="<?php echo htmlspecialchars($organisateur['nom']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Prénom <span>*</span></label>
                            <input type="text" name="prenom" value="<?php echo htmlspecialchars($organisateur['prenom']); ?>" required>
                        </div>
                    </div>
 
                    <div class="form-group">
                        <label>Département <span>*</span></label>
                        <input type="text" name="departement" value="<?php echo htmlspecialchars($organisateur['departement']); ?>" required>
                    </div>
 
                    <div class="form-group">
                        <label>Email <span>*</span></label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($organisateur['email']); ?>" required>
                    </div>
 
                    <div class="form-group">
                        <label>Sexe <span>*</span></label>
                        <select name="sexe" required>
                            <option value="">Sélectionnez</option>
                            <option value="homme" <?php echo ($organisateur['sexe'] === 'homme') ? 'selected' : ''; ?>>Homme</option>
                            <option value="femme" <?php echo ($organisateur['sexe'] === 'femme') ? 'selected' : ''; ?>>Femme</option>
                        </select>
                    </div>
 
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Enregistrer les modifications</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
