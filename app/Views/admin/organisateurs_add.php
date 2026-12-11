<?php $currentPage = 'organisateurs'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Organisateur - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/index_admin.css">
    <link rel="stylesheet" href="css/form_admin.css">
</head>
<style>
.icon-btn { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 50%; text-decoration: none; transition: all 0.2s; background: transparent; }
.icon-view { color: #17a2b8; }
.icon-edit { color: #ffc107; }
.icon-delete { color: #dc3545; }
.icon-btn:hover { background: #f8f9fa; transform: scale(1.1); }
</style>
<body>
    <div class="dashboard-container">
        <?php require_once __DIR__ . '/sidebar.php'; ?>
        <main class="main-content">
            <div class="container form-container">
                <div class="header">
                    <h1><i class="fas fa-plus-circle"></i> Ajouter un Organisateur</h1>
                    <a href="index.php?action=organisateurs" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
                </div>
                <form action="index.php?action=organisateurs_create" method="POST">
                    <div class="form-row">
                        <div class="form-group"><label>Nom :<span>*</span></label><input type="text" name="nom" required></div>
                        <div class="form-group"><label>Prénom : <span>*</span></label><input type="text" name="prenom" required></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>Nom de club : <span>*</span></label><input type="text" name="nom_club" required></div>
                        <div class="form-group">
                            <label>Département : <span>*</span></label>
                            <select name="departement" required>
                                <option value="">Sélectionnez un département</option>
                                <option value="IT">IT</option>
                                <option value="GM">GM</option>
                                <option value="GP">GP</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group"><label>E-mail :<span>*</span></label><input type="email" name="email" required></div>
                    <div class="form-row">
                        <div class="form-group"><label>Mot de passe : <span>*</span></label><input type="password" name="motdepasse" required></div>
                        <div class="form-group"><label>Confirmer le mot de passe <span>*</span></label><input type="password" name="confirm_mdp" required></div>
                    </div>
                    <div class="form-group">
                        <label>Sexe : <span>*</span></label>
                        <div class="radio-group">
                            <label class="radio-option"><input type="radio" name="sexe" value="homme" required><p>Homme</p></label>
                            <label class="radio-option"><input type="radio" name="sexe" value="femme" required><p>Femme</p></label>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Ajouter l'organisateur</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
