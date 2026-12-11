<?php $currentPage = 'events'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Événement - ISET Kélibia</title>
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
                    <h1><i class="fas fa-plus-circle"></i> Ajouter un événement</h1>
                    <a href="index.php?action=events" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
                </div>
                <form action="index.php?action=events_create" method="POST">
                    <div class="form-group">
                        <label>Titre de l'événement <span>*</span></label>
                        <input type="text" name="titre" placeholder="Ex: Conférence sur l'IA" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" placeholder="Description détaillée..."></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date de début <span>*</span></label>
                            <input type="date" name="date_debut" required>
                        </div>
                        <div class="form-group">
                            <label>Date de fin <span>*</span></label>
                            <input type="date" name="date_fin" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Lieu <span>*</span></label>
                            <input type="text" name="lieu" placeholder="Ex: Salle de conférence" required>
                        </div>
                        <div class="form-group">
                            <label>Organisateur <span>*</span></label>
                            <input type="text" name="organisateur" placeholder="Nom de l'organisateur" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Type d'événement <span>*</span></label>
                            <select name="type_event" required>
                                <option value="">Sélectionnez un type</option>
                                <option value="culturel">Culturel</option>
                                <option value="conference">Conférence</option>
                                <option value="académique">Académique</option>
                                <option value="sportif">Sportif</option>
                                <option value="social">Social</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Capacité maximale <span>*</span></label>
                            <input type="number" name="capacite_max" placeholder="100" min="1" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Ajouter l'événement</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
