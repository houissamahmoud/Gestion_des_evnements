<?php $currentPage = 'participants'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le participant - ISET Kélibia</title>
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
                    <h1><i class="fas fa-user-edit"></i> Modifier le participant</h1>
                    <a href="index.php?action=participants" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
                </div>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">Une erreur est survenue. Veuillez réessayer.</div>
                <?php endif; ?>
                <form action="index.php?action=participants_update" method="POST">
                    <input type="hidden" name="id_cand" value="<?php echo htmlspecialchars($participant['id_cand']); ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nom : <span>*</span></label>
                            <input type="text" name="nom" value="<?php echo htmlspecialchars($participant['nom']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Prénom : <span>*</span></label>
                            <input type="text" name="prenom" value="<?php echo htmlspecialchars($participant['prenom']); ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Département : <span>*</span></label>
                        <select name="departement" required>
                            <option value="">Sélectionnez un département</option>
                            <?php foreach (['IT','GM','GP'] as $dep): ?>
                                <option value="<?php echo $dep; ?>" <?php echo ($participant['departement'] === $dep) ? 'selected' : ''; ?>>
                                    <?php echo $dep; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>E-mail : <span>*</span></label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($participant['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Sexe : <span>*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="sexe" value="homme" <?php echo ($participant['sexe'] === 'homme') ? 'checked' : ''; ?> required>
                                <p>Homme</p>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="sexe" value="femme" <?php echo ($participant['sexe'] === 'femme') ? 'checked' : ''; ?> required>
                                <p>Femme</p>
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Enregistrer les modifications</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
