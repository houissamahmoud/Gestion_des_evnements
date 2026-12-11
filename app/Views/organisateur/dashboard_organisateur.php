<?php $currentPage = 'dashboard_organisateur'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Organisateur - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/index_admin.css">
</head>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5;overflow: auto; }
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
.dashboard-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
.dashboard-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.card-header { padding: 20px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center; }
.card-body { padding: 20px; }
.user-info { display: flex; align-items: center; gap: 10px; }
.user-info i { font-size: 2rem; }
.user-name { font-weight: 600; font-size: 0.9rem; }
.user-role { font-size: 0.8rem; opacity: 0.7; }
.main-content { flex: 1; margin-left: 280px; padding: 20px; }
.top-bar { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.top-bar h1 { font-size: 1.5rem; color: #333; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px; }.stat-card { background: white; border-radius: 10px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: transform 0.3s; }
.stat-card:hover { transform: translateY(-5px); }
.stat-icon { width: 60px; height: 60px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
.stat-icon.events { background: #e3f2fd; color: #2196f3; }
.stat-details h3 { font-size: 1.8rem; margin-bottom: 5px; color: #333; }
.stat-details p { color: #666; }
</style>
<body>
    <div class="dashboard-container">
        <?php require_once __DIR__ . '/sidebar_organisateur.php'; ?>
        <main class="main-content">
        <header class="top-bar">
                <h1>Tableau de Bord de l'organisateur</h1>
                <div class="top-bar-right">
                    <div class="date">
                        <i class="fas fa-calendar-alt"></i>
                        <?php echo date('d/m/Y'); ?>
                    </div>
                </div>
            </header>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon events"><i class="fas fa-calendar-check"></i></div>
                    <div class="stat-details">
                        <h3><?= $total_events ?? 0 ?></h3>
                        <p>Événements</p>
                    </div>
                </div>
            </div>
            <!-- Événements récents -->
            <div style="display:grid; grid-template-columns: repeat(2,1fr); gap:20px; margin-top:20px;">
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><i class="fas fa-calendar-alt"></i> Mes événements récents</h3>
                        <a href="index.php?action=events" class="view-all">Voir tout</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_events)): ?>
                            <p class="no-data">Aucun événement créé</p>
                        <?php else: ?>
                            <?php foreach ($recent_events as $event): ?>
                                <div class="event-item">
                                    <div class="event-date">
                                        <span class="day"><?= date('d', strtotime($event['date_debut'])) ?></span>
                                        <span class="month"><?= date('M', strtotime($event['date_debut'])) ?></span>
                                    </div>
                                    <div class="event-info">
                                        <h4><?= htmlspecialchars($event['titre']) ?></h4>
                                        <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($event['lieu'] ?? 'Non défini') ?></p>
                                        <p><i class="fas fa-users"></i> <?= $event['inscrits_count'] ?> / <?= $event['capacite_max'] ?> inscrits</p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

    <!-- Types d'événements -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-chart-pie"></i> Mes types d'événements</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($types)): ?>
                        <p class="no-data">Aucune donnée</p>
                    <?php else: ?>
                        <?php foreach ($types as $type): ?>
                            <div class="stat-row">
                                <span class="stat-label"><?= ucfirst($type['type_event']) ?></span>
                                <span class="stat-value"><?= $type['count'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="dashboard-card quick-actions" style="margin-top: 20px;">
                    <div class="card-header">
                        <h3><i class="fas fa-bolt"></i> Actions rapides</h3>
                    </div>
                    <div class="card-body">
                        <a href="index.php?action=org_event_create" class="action-btn">
                            <i class="fas fa-plus-circle"></i> <span>Nouvel événement</span>
                        </a>
                        <a href="index.php?action=events_organisateur" class="action-btn">
                            <i class="fas fa-calendar-alt"></i> <span>Voir mes évènements</span>
                        </a>

                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>