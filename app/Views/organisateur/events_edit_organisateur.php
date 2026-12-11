<?php $currentPage = 'org_event_edit'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Événement - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/index_admin.css">
</head>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; overflow: auto; }
.dashboard-container { display: flex; min-height: 100vh; }
.sidebar { width: 280px; background: #0d6efd; color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; overflow-y: auto; }
.sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
.sidebar-header .logo { width: 100px; height: 100px; border-radius: 50%; margin-bottom: 15px; border: 3px solid white; object-fit: cover; }
.sidebar-header h3 { font-size: 1.2rem; margin-bottom: 5px; }
.sidebar-header p { font-size: 0.85rem; opacity: 0.8; }
.sidebar-nav { flex: 1; padding: 20px 0; }
.sidebar-nav a { display: flex; align-items: center; padding: 12px 25px; color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s; margin: 5px 0; }
.sidebar-nav a:hover { background: rgba(255,255,255,0.1); color: white; }
.sidebar-nav a.active { background: rgba(255,255,255,0.2); color: white; border-left: 4px solid white; }
.sidebar-nav a i { width: 25px; margin-right: 10px; font-size: 1.1rem; }
.sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
.user-info { display: flex; align-items: center; gap: 10px; }
.user-info i { font-size: 2rem; }
.user-name { font-weight: 600; font-size: 0.9rem; }
.user-role { font-size: 0.8rem; opacity: 0.7; }
.main-content { flex: 1; margin-left: 280px; padding: 30px; }
.form-container { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); max-width: 800px;margin: 0 auto; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0; }
.header h1 { font-size: 1.4rem; color: #333; }
.header h1 i { color: #f59e0b; margin-right: 10px; }
.btn-back { background: #f5f5f5; color: #555; padding: 9px 18px; border-radius: 8px; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 6px; }
.btn-back:hover { background: #e0e0e0; }
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 7px; font-weight: 500; color: #444; font-size: 0.9rem; }
.form-group label span { color: #e53935; }
.form-group input, .form-group textarea, .form-group select {
    width: 100%; padding: 11px 14px; border: 1px solid #ddd; border-radius: 8px;
    font-size: 0.9rem; font-family: inherit; outline: none; transition: border-color 0.2s;
}
.form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,0.1); }
.form-group textarea { resize: vertical; min-height: 100px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.btn-submit { background: #f59e0b; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 8px; margin-top: 10px; }
.btn-submit:hover { background: #d97706; }
.alert-error { background: #fce4ec; color: #c62828; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
</style>
<body>
<div class="dashboard-container">
    <?php require_once __DIR__ . '/sidebar_organisateur.php'; ?>

    <main class="main-content">
        <div class="form-container">
            <div class="header">
                <h1><i class="fas fa-edit"></i> Modifier l'événement</h1>
                <a href="index.php?action=events_organisateur" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    Une erreur s'est produite. Veuillez réessayer.
                </div>
            <?php endif; ?>

            <form action="index.php?action=org_event_update" method="POST">
                <input type="hidden" name="id_event" value="<?= $event['id_event'] ?>">

                <div class="form-group">
                    <label>Titre de l'événement <span>*</span></label>
                    <input type="text" name="titre" value="<?= htmlspecialchars($event['titre']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description"><?= htmlspecialchars($event['description']) ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Date de début <span>*</span></label>
                        <input type="date" name="date_debut" value="<?= $event['date_debut'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Date de fin <span>*</span></label>
                        <input type="date" name="date_fin" value="<?= $event['date_fin'] ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Lieu <span>*</span></label>
                        <input type="text" name="lieu" value="<?= htmlspecialchars($event['lieu']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Capacité maximale <span>*</span></label>
                        <input type="number" name="capacite_max" value="<?= $event['capacite_max'] ?>" min="1" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Type d'événement <span>*</span></label>
                    <select name="type_event" required>
                        <option value="">Sélectionnez un type</option>
                        <?php foreach (['culturel','conference','académique','sportif','social'] as $type): ?>
                            <option value="<?= $type ?>" <?= $event['type_event'] === $type ? 'selected' : '' ?>>
                                <?= ucfirst($type) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Enregistrer les modifications
                </button>
            </form>
        </div>
    </main>
</div>
</body>
</html>
