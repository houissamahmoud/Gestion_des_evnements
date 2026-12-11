<?php $currentPage = 'events_organisateur'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Événements - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/index_admin.css">
</head>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; }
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
.main-content { flex: 1; margin-left: 280px; padding: 20px; }
.top-bar { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.top-bar h1 { font-size: 1.5rem; color: #333; }
.btn-add { background: #0d6efd; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 0.9rem; }
.btn-add:hover { background: #0b5ed7; }
.search-bar { background: white; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.search-bar form { display: flex; gap: 10px; }
.search-bar input { flex: 1; padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem; outline: none; }
.search-bar input:focus { border-color: #0d6efd; }
.search-bar button { background: #0d6efd; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }
.events-table { background: white; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); overflow: hidden; }
table { width: 100%; border-collapse: collapse; }
thead { background: #0d6efd; color: white; }
thead th { padding: 15px 20px; text-align: left; font-weight: 500; }
tbody tr { border-bottom: 1px solid #f0f0f0; transition: background 0.2s; }
tbody tr:hover { background: #f8f9ff; }
tbody td { padding: 15px 20px; color: #555; font-size: 0.9rem; }
.badge { padding: 4px 12px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
.badge-conference { background: #e3f2fd; color: #1565c0; }
.badge-atelier { background: #e8f5e9; color: #2e7d32; }
.badge-seminaire { background: #fff3e0; color: #e65100; }
.badge-formation { background: #fce4ec; color: #c62828; }
.badge-autre { background: #f3e5f5; color: #6a1b9a; }
.icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.9rem;
    margin-right: 4px;
}
.btn-details { background: #e3f2fd; color: #1565c0; }
.btn-details:hover { background: #bbdefb; }
.btn-edit { background: #fff3e0; color: #e65100; }
.btn-edit:hover { background: #ffe0b2; }
.btn-delete { background: #fce4ec; color: #c62828; }
.btn-delete:hover { background: #f8bbd0; }
.btn-followers { background: #e8f5e9; color: #2e7d32; align-items: center; }
.btn-followers:hover { background: #c8e6c9; }
.pagination { display: flex; justify-content: center; gap: 8px; padding: 20px; }
.pagination a, .pagination span { padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; border: 1px solid #ddd; color: #555; }
.pagination a:hover { background: #0d6efd; color: white; border-color: #0d6efd; }
.pagination .current { background: #0d6efd; color: white; border-color: #0d6efd; }
.no-data { text-align: center; padding: 50px; color: #999; }
.no-data i { font-size: 3rem; margin-bottom: 10px; display: block; }
</style>

<body>
<div class="dashboard-container">
    <?php require_once __DIR__ . '/sidebar_organisateur.php'; ?>

    <main class="main-content">
        <!-- Top bar -->
        <div class="top-bar">
            <h1><i class="fas fa-calendar-alt" style="color:#0d6efd; margin-right:10px;"></i>Mes Événements</h1>
            <a href="index.php?action=org_event_add" class="btn-add">
                <i class="fas fa-plus"></i> Nouvel événement
            </a>
        </div>

        <!-- Recherche -->
        <div class="search-bar">
            <form method="GET" action="index.php">
                <input type="hidden" name="action" value="events_organisateur">
                <input type="text" name="search" placeholder="Rechercher par titre..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit"><i class="fas fa-search"></i> Rechercher</button>
                <?php if (!empty($search)): ?>
                    <a href="index.php?action=events_organisateur" style="padding:10px 15px; color:#666; text-decoration:none;">
                        <i class="fas fa-times"></i> Effacer
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Tableau -->
        <div class="events-table">
            <?php if (empty($events)): ?>
                <div class="no-data">
                    <i class="fas fa-calendar-times"></i>
                    <p>Aucun événement trouvé</p>
                    <a href="index.php?action=org_event_add" class="btn-add" style="display:inline-flex; margin-top:15px;">
                        <i class="fas fa-plus"></i> Créer un événement
                    </a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Titre</th>
                            <th>Type</th>
                            <th>Lieu</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Capacité</th>
                            <th>Inscrits</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $i => $event): ?>
                        <tr>
                            <td><?= $start + $i + 1 ?></td>
                            <td><strong><?= htmlspecialchars($event['titre']) ?></strong></td>
                            <td>
                                <span class="badge badge-<?= strtolower($event['type_event']) ?>">
                                    <?= ucfirst($event['type_event']) ?>
                                </span>
                            </td>
                            <td><i class="fas fa-map-marker-alt" style="color:#0d6efd;"></i> <?= htmlspecialchars($event['lieu'] ?? '-') ?></td>
                            <td><?= date('d/m/Y', strtotime($event['date_debut'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($event['date_fin'])) ?></td>
                            <td><i class="fas fa-users" style="color:#4caf50;"></i> <?= $event['capacite_max'] ?></td>
                            <td>
                                <a href="index.php?action=org_event_participants&id=<?= $event['id_event'] ?>" 
                                   class="icon-btn btn-followers" title="Voir les inscrits">
                                     <i class="fas fa-users"></i>
                                 </a>
                                 <span style="font-weight: 600; color: #2e7d32;"><?= $event['inscrits_count'] ?></span>
                            </td>
                            <td>
                                
                                <a href="index.php?action=org_event_details&id=<?= $event['id_event'] ?>" class="icon-btn btn-details" title="Détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="index.php?action=org_event_edit&id=<?= $event['id_event'] ?>" class="icon-btn btn-edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="index.php?action=org_event_delete&id_event=<?= $event['id_event'] ?>" class="icon-btn btn-delete" 
                                onclick="return confirm('Supprimer ?')" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?action=events_organisateur&page=<?= $page-1 ?>&search=<?= urlencode($search) ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php if ($p == $page): ?>
                            <span class="current"><?= $p ?></span>
                        <?php else: ?>
                            <a href="?action=events_organisateur&page=<?= $p ?>&search=<?= urlencode($search) ?>"><?= $p ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?action=events_organisateur&page=<?= $page+1 ?>&search=<?= urlencode($search) ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>