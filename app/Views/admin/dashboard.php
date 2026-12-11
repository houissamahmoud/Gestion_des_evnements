<?php $currentPage = 'dashboard'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Administrateur - ISET Kélibia</title>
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
.sidebar-nav a.logout { margin-top: 20px; }
.sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
.user-info { display: flex; align-items: center; gap: 10px; }
.user-info i { font-size: 2rem; }
.user-name { font-weight: 600; font-size: 0.9rem; }
.user-role { font-size: 0.8rem; opacity: 0.7; }
.main-content { flex: 1; margin-left: 280px; padding: 20px; }
.top-bar { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.top-bar h1 { font-size: 1.5rem; color: #333; }
.date { color: #4b5563; }
.date i { margin-right: 8px; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
.stat-card { background: white; border-radius: 10px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: transform 0.3s; }
.stat-card:hover { transform: translateY(-5px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); }
.stat-icon { width: 60px; height: 60px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
.stat-icon.events { background: #e3f2fd; color: #2196f3; }
.stat-icon.participants { background: #e8f5e9; color: #4caf50; }
.stat-icon.organisateurs { background: #fff3e0; color: #ff9800; }
.stat-icon.inscriptions { background: #fce4ec; color: #e91e63; }
.stat-details { flex: 1; }
.stat-details h3 { font-size: 1.8rem; margin-bottom: 5px; color: #333; }
.stat-details p { color: #4b5563; margin-bottom: 5px; }
.stat-trend { font-size: 0.8rem; display: inline-flex; align-items: center; gap: 3px; }
.stat-trend.positive { color: #4caf50; }
.stat-trend.neutral { color: #ff9800; }
.dashboard-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
.dashboard-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.card-header { padding: 20px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center; }
.card-header h3 { font-size: 1.1rem; color: #333; }
.card-header h3 i { margin-right: 8px; color: #667eea; }
.view-all { color: #667eea; text-decoration: none; font-size: 0.9rem; }
.card-body { padding: 20px; }
.event-item { display: flex; gap: 15px; padding: 15px 0; border-bottom: 1px solid #f0f0f0; }
.event-item:last-child { border-bottom: none; }
.event-date { text-align: center; min-width: 60px; }
.event-date .day { display: block; font-size: 1.5rem; font-weight: bold; color: #667eea; }
.event-date .month { font-size: 0.8rem; color: #4b5563; }
.event-info { flex: 1; }
.event-info h4 { margin-bottom: 5px; color: #333; }
.event-info p { font-size: 0.85rem; color: #4b5563; margin-bottom: 5px; }
.event-meta { display: flex; gap: 15px; flex-wrap: wrap; }
.event-meta span { font-size: 0.8rem; color: #4b5563; }
.event-meta i { margin-right: 3px; }
.stat-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
.stat-row:last-child { border-bottom: none; }
.stat-label { color: #4b5563; }
.stat-value { font-weight: bold; color: #667eea; }
.quick-actions { grid-column: span 2; }
.action-btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; margin: 5px; background: #f5f5f5; border-radius: 5px; color: #333; text-decoration: none; transition: all 0.3s; }
.action-btn:hover { background: #667eea; color: white; transform: translateY(-2px); }
.no-data-container { text-align: center; padding: 40px 20px; }
.no-data { text-align: center; color: #4b5563; padding: 20px; }
.btn-add-event { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
@media (max-width: 768px) {
    .sidebar { width: 70px; }
    .sidebar-header h3, .sidebar-header p, .sidebar-nav span, .user-info div { display: none; }
    .main-content { margin-left: 70px; }
    .dashboard-grid { grid-template-columns: 1fr; }
    .quick-actions { grid-column: span 1; }
    .stats-grid { grid-template-columns: 1fr; }
}
</style>

<body>
    <div class="dashboard-container">

        <?php require_once __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
            <header class="top-bar">
                <h1>Tableau de Bord</h1>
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
                        <h3><?php echo $total_events; ?></h3>
                        <p>Événements</p>
                        <span class="stat-trend positive"><i class="fas fa-arrow-up"></i> +5%</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon participants"><i class="fas fa-user-friends"></i></div>
                    <div class="stat-details">
                        <h3><?php echo $total_participants; ?></h3>
                        <p>Participants</p>
                        <span class="stat-trend positive"><i class="fas fa-arrow-up"></i> +12%</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon organisateurs"><i class="fas fa-user-tie"></i></div>
                    <div class="stat-details">
                        <h3><?php echo $total_organisateurs; ?></h3>
                        <p>Organisateurs</p>
                        <span class="stat-trend neutral"><i class="fas fa-minus"></i> 0%</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon inscriptions"><i class="fas fa-user-plus"></i></div>
                    <div class="stat-details">
                        <h3><?php echo $total_inscription; ?></h3>
                        <p>Inscriptions</p>
                        <span class="stat-trend positive"><i class="fas fa-arrow-up"></i> +23%</span>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid" style="grid-template-columns: repeat(2, 1fr);">
                <div class="dashboard-card events-card">
                    <div class="card-header">
                        <h3><i class="fas fa-calendar-alt"></i> Événements récents</h3>
                        <a href="index.php?action=events" class="view-all">Voir tout</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_events)): ?>
                            <div class="no-data-container">
                                <i class="fas fa-calendar-times" style="font-size: 3rem; color: #ccc; margin-bottom: 10px;"></i>
                                <p class="no-data">Aucun événement </p>
                                <a href="index.php?action=events_add" class="btn-add-event">
                                    <i class="fas fa-plus"></i> Créer un événement
                                </a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recent_events as $event): ?>
                                <div class="event-item">
                                    <div class="event-date">
                                        <span class="day"><?php echo date('d', strtotime($event['date_debut'])); ?></span>
                                        <span class="month"><?php echo date('M', strtotime($event['date_debut'])); ?></span>
                                    </div>
                                    <div class="event-info">
                                        <h4><?php echo htmlspecialchars($event['titre']); ?></h4>
                                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['lieu'] ?? 'Lieu non défini'); ?></p>
                                        <p class="event-meta">
                                            <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($event['organisateur']); ?></span>
                                            <span><i class="fas fa-tag"></i> <?php echo ucfirst($event['type_event']); ?></span>
                                            <span><i class="fas fa-users"></i> <?php echo $event['capacite_max']; ?> places</span>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-pie"></i> Types d'événements</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($types)):
                            foreach ($types as $type): ?>
                                <div class="stat-row">
                                    <span class="stat-label"><?php echo ucfirst($type['type_event']); ?></span>
                                    <span class="stat-value"><?php echo $type['count']; ?></span>
                                </div>
                            <?php endforeach;
                        else: ?>
                            <p class="no-data">Aucune donnée</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="dashboard-card quick-actions">
                    <div class="card-header">
                        <h3><i class="fas fa-bolt"></i> Actions rapides</h3>
                    </div>
                    <div class="card-body">
                        <a href="index.php?action=events_add" class="action-btn">
                            <i class="fas fa-plus-circle"></i> <span>Nouvel événement</span>
                        </a>
                        <a href="index.php?action=participants_add" class="action-btn">
                            <i class="fas fa-user-plus"></i> <span>Ajouter participant</span>
                        </a>
                        <a href="index.php?action=organisateurs_add" class="action-btn">
                            <i class="fas fa-user-tie"></i> <span>Ajouter organisateur</span>
                        </a>
                        <a href="index.php?action=expoter_donnes" class="action-btn">
                            <i class="fas fa-file-export"></i> <span>Exporter les données</span>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
