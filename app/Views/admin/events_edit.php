<?php $currentPage = 'events'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'événement - ISET Kélibia</title>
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
                    <h1><i class="fas fa-edit"></i> Modifier l'événement</h1>
                    <a href="index.php?action=events" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
                </div>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">Une erreur est survenue. Veuillez réessayer.</div>
                <?php endif; ?>
                <form action="index.php?action=events_update" method="POST">
                    <input type="hidden" name="id_event" value="<?php echo htmlspecialchars($event['id_event']); ?>">
                    <div class="form-group">
                        <label>Titre de l'événement <span>*</span></label>
                        <input type="text" name="titre" value="<?php echo htmlspecialchars($event['titre']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description"><?php echo htmlspecialchars($event['description']); ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date de début <span>*</span></label>
                            <input type="date" name="date_debut" value="<?php echo $event['date_debut']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Date de fin <span>*</span></label>
                            <input type="date" name="date_fin" value="<?php echo $event['date_fin']; ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Lieu <span>*</span></label>
                            <input type="text" name="lieu" value="<?php echo htmlspecialchars($event['lieu']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Organisateur <span>*</span></label>
                            <input type="text" name="organisateur" value="<?php echo htmlspecialchars($event['organisateur']); ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Type d'événement <span>*</span></label>
                            <select name="type_event" required>
                                <option value="">Sélectionnez un type</option>
                                <?php foreach (['culturel','conference','académique','sportif','social'] as $type): ?>
                                    <option value="<?php echo $type; ?>" <?php echo ($event['type_event'] === $type) ? 'selected' : ''; ?>>
                                        <?php echo ucfirst($type); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Capacité maximale <span>*</span></label>
                            <input type="number" name="capacite_max" value="<?php echo $event['capacite_max']; ?>" min="1" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Enregistrer les modifications</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
