<?php $currentPage = 'org_event_details'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Événement - ISET Kélibia</title>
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
.details-container { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); max-width: 800px; margin: 0 auto; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0; }
.header h1 { font-size: 1.4rem; color: #333; }
.header h1 i { color: #0d6efd; margin-right: 10px; }
.btn-back { background: #f5f5f5; color: #555; padding: 9px 18px; border-radius: 8px; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 6px; }
.btn-back:hover { background: #e0e0e0; }
.detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
.detail-item { background: #f8f9ff; border-radius: 10px; padding: 18px; border-left: 4px solid #0d6efd; }
.detail-item.full { grid-column: span 2; }
.detail-item label { display: block; font-size: 0.78rem; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
.detail-item p { color: #333; font-size: 0.95rem; }
.badge { display: inline-block; padding: 5px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 600; }
.badge-conference { background: #e3f2fd; color: #1565c0; }
.badge-culturel { background: #f3e5f5; color: #6a1b9a; }
.badge-académique { background: #e8f5e9; color: #2e7d32; }
.badge-sportif { background: #fff3e0; color: #e65100; }
.badge-social { background: #fce4ec; color: #c62828; }
.actions { display: flex; gap: 12px; margin-top: 10px; }
.btn-edit { background: #fff3e0; color: #e65100; padding: 10px 22px; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 7px; font-size: 0.9rem; }
.btn-edit:hover { background: #ffe0b2; }
.btn-delete { background: #fce4ec; color: #c62828; padding: 10px 22px; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 7px; font-size: 0.9rem; }
.btn-delete:hover { background: #f8bbd0; }
</style>
<body>
<div class="dashboard-container">
    <?php require_once __DIR__ . '/sidebar_organisateur.php'; ?>

    <main class="main-content">
        <div class="details-container">
            <div class="header">
                <h1><i class="fas fa-calendar-alt"></i> Détails de l'événement</h1>
                <a href="index.php?action=events_organisateur" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <div class="detail-grid">
                <div class="detail-item full">
                    <label><i class="fas fa-heading"></i> Titre</label>
                    <p><?= htmlspecialchars($event['titre']) ?></p>
                </div>

                <div class="detail-item">
                    <label><i class="fas fa-tag"></i> Type</label>
                    <p><span class="badge badge-<?= strtolower($event['type_event']) ?>"><?= ucfirst($event['type_event']) ?></span></p>
                </div>

                <div class="detail-item">
                    <label><i class="fas fa-map-marker-alt"></i> Lieu</label>
                    <p><?= htmlspecialchars($event['lieu'] ?? 'Non défini') ?></p>
                </div>

                <div class="detail-item">
                    <label><i class="fas fa-calendar-check"></i> Date de début</label>
                    <p><?= date('d/m/Y', strtotime($event['date_debut'])) ?></p>
                </div>

                <div class="detail-item">
                    <label><i class="fas fa-calendar-times"></i> Date de fin</label>
                    <p><?= date('d/m/Y', strtotime($event['date_fin'])) ?></p>
                </div>

                <div class="detail-item">
                    <label><i class="fas fa-users"></i> Capacité maximale</label>
                    <p><?= $event['capacite_max'] ?> participants</p>
                </div>

                <div class="detail-item">
                    <label><i class="fas fa-user-tie"></i> Organisateur</label>
                    <p><?= htmlspecialchars($event['organisateur']) ?></p>
                </div>

                <div class="detail-item full">
                    <label><i class="fas fa-align-left"></i> Description</label>
                    <p><?= nl2br(htmlspecialchars($event['description'] ?? 'Aucune description')) ?></p>
                </div>
            </div>

            <div class="actions">
                <a href="index.php?action=org_event_edit&id=<?= $event['id_event'] ?>" class="btn-edit">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                <a href="index.php?action=org_event_delete&id_event=<?= $event['id_event'] ?>"
                   class="btn-delete"
                   onclick="return confirm('Supprimer cet événement définitivement ?')">
                    <i class="fas fa-trash"></i> Supprimer
                </a>
            </div>
        </div>
    </main>
</div>
</body>
</html>
