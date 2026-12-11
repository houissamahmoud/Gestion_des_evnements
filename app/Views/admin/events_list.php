<?php $currentPage = 'events'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Événements - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/index_admin.css">
    <style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
body { overflow: auto; }
.sidebar { width: 280px; background: #0d6efd; color: white; padding: 25px 0; position: fixed; height: 100vh; overflow-y: auto; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
.sidebar-header .logo { width: 100px; height: 100px; border-radius: 50%; margin-bottom: 15px; border: 3px solid white; object-fit: cover; }
.sidebar-header { text-align: center; padding: 0 20px 25px; border-bottom: 1px solid rgba(255,255,255,0.2); }
.sidebar-header p { margin: 5px 0 0; font-size: 14px; opacity: 0.9; }
.sidebar-nav { padding: 20px 0; }
.sidebar-nav a { display: flex; align-items: center; padding: 12px 25px; color: white; text-decoration: none; transition: 0.3s; gap: 12px; }
.sidebar-nav a i { width: 20px; font-size: 18px; }
.sidebar-nav a:hover { background: rgba(255,255,255,0.2); padding-left: 30px; }
.sidebar-nav a.active { background: rgba(255,255,255,0.3); border-left: 4px solid white; }
.sidebar-nav a.logout { margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.2); }
.sidebar-nav a.logout:hover { background: rgba(255,0,0,0.3); }
.sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
.user-info { display: flex; align-items: center; gap: 10px; }
.user-info i { font-size: 2rem; }
.user-name { font-weight: 600; font-size: 0.9rem; }
.user-role { font-size: 0.8rem; opacity: 0.7; }
.main-content { flex: 1; margin-left: 280px; padding: 20px; }
.container { max-width: 1400px; margin: 0 auto; background: white; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); padding: 25px; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
h1 { color: #0d6efd; font-size: 28px; display: flex; align-items: center; gap: 10px; }
h1 i { font-size: 32px; }
.btn-add { background: #0d6efd; color: white; padding: 12px 25px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.3s; text-decoration: none; }
.btn-add:hover { background: #084298; transform: translateY(-2px); text-decoration: none; color: white; }
.filters { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
.filter-input { padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; flex: 1; min-width: 200px; }
.filter-select { padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; min-width: 150px; }
.table-wrapper { overflow-x: auto; border-radius: 8px; border: 1px solid #e0e0e0; }
table { width: 100%; border-collapse: collapse; min-width: 1200px; }
th { background: #0d6efd; color: white; font-weight: 600; padding: 15px 10px; text-align: left; font-size: 14px; }
td { padding: 12px 10px; border-bottom: 1px solid #e0e0e0; font-size: 14px; }
tr:hover { background: #f5f5f5; }
.status-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; }
.status-upcoming { background: #e3f2fd; color: #0d6efd; }
.status-ongoing { background: #c8e6c9; color: #2e7d32; }
.status-past { background: #ffebee; color: #c62828; }
.actions { display: flex; gap: 8px; white-space: nowrap; }
.pagination { display: flex; justify-content: center; gap: 5px; margin-top: 25px; }
.page-btn { padding: 8px 15px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; transition: 0.3s; color: #0d6efd; text-decoration: none; }
.page-btn:hover { background: #0d6efd; color: white; border-color: #0d6efd; text-decoration: none; }
.page-btn.active { background: #0d6efd; color: white; border-color: #0d6efd; }
.page-btn.disabled { opacity: 0.5; cursor: not-allowed; pointer-events: none; }
.page-dots { padding: 8px 15px; color: #666; }
.info-text { color: #666; font-size: 14px; margin-top: 15px; text-align: center; }
.filter-btn { padding: 10px 20px; background: #0d6efd; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; transition: 0.3s; }
.filter-btn:hover { background: #084298; }
.icon-btn { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 50%; text-decoration: none; transition: all 0.2s; background: transparent; }
.icon-view { color: #17a2b8; }
.icon-edit { color: #ffc107; }
.icon-delete { color: #dc3545; }
.icon-btn:hover { background: #f8f9fa; transform: scale(1.1); }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php require_once __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
            <div class="container">
                <div class="header">
                    <h1><i class="fas fa-calendar-alt"></i> Gestion des Événements</h1>
                    <a href="index.php?action=events_add" class="btn-add">
                        <i class="fas fa-plus"></i> Ajouter un événement
                    </a>
                </div>

                <?php
                // Fonction pour construire l'URL avec les paramètres existants
                function buildUrl($newPage) {
                    $params = $_GET;
                    $params['page'] = $newPage;
                    return 'index.php?' . http_build_query($params);
                }
                ?>

                <form method="GET" action="index.php" class="filters">
                    <input type="hidden" name="action" value="events">
                    <input type="text" class="filter-input" placeholder="Rechercher par titre..." 
                        name="searchTitre" value="<?php echo htmlspecialchars($searchTitre); ?>">
                    <input type="text" class="filter-input" placeholder="Rechercher par organisateur..." 
                        name="searchOrganisateur" value="<?php echo htmlspecialchars($searchOrganisateur); ?>">
                    <select class="filter-select" name="filterType">
                        <option value="">Tous les types</option>
                        <option value="culturel" <?php echo $filterType == 'culturel' ? 'selected' : ''; ?>>Culturel</option>
                        <option value="conference" <?php echo $filterType == 'conference' ? 'selected' : ''; ?>>Conférence</option>
                        <option value="académique" <?php echo $filterType == 'académique' ? 'selected' : ''; ?>>Académique</option>
                        <option value="sportif" <?php echo $filterType == 'sportif' ? 'selected' : ''; ?>>Sportif</option>
                        <option value="social" <?php echo $filterType == 'social' ? 'selected' : ''; ?>>Social</option>
                    </select>
                    <button type="submit" class="filter-btn">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                </form>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Organisateur</th>
                                <th>Titre</th>
                                <th>Description</th>
                                <th nowrap>Date début</th>
                                <th nowrap>Date fin</th>
                                <th>Lieu</th>
                                <th>Type</th>
                                <th nowrap>Capacité max</th>
                                <th nowrap>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($totalRows > 0): ?>
                                <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                                    $today = date('Y-m-d');
                                    if($today < $row['date_debut']) {
                                        $status = 'À venir';
                                        $statusClass = 'status-upcoming';
                                    } elseif($today >= $row['date_debut'] && $today <= $row['date_fin']) {
                                        $status = 'En cours';
                                        $statusClass = 'status-ongoing';
                                    } else {
                                        $status = 'Terminé';
                                        $statusClass = 'status-past';
                                    }
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['organisateur']); ?></td>
                                    <td><?php echo htmlspecialchars($row['titre']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($row['description'], 0, 30)) . (strlen($row['description']) > 30 ? '...' : ''); ?></td>
                                    <td nowrap><?php echo ($row['date_debut']); ?></td>
                                    <td nowrap><?php echo ($row['date_fin']); ?></td>
                                    <td><?php echo htmlspecialchars($row['lieu']); ?></td>
                                    <td><span class='status-badge' style='background:#e3f2fd; color:#0d6efd;'><?php echo htmlspecialchars($row['type_event']); ?></span></td>
                                    <td><?php echo ($row['capacite_max']); ?></td>
                                    <td nowrap><span class='status-badge <?php echo $statusClass; ?>'><?php echo $status; ?></span></td>
                                    <td class='actions'>
                                        <a href="index.php?action=events_details&id=<?php echo $row['id_event']; ?>" class="icon-btn icon-view" title="Détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="index.php?action=events_modify&id_event=<?php echo $row['id_event']; ?>" class="icon-btn icon-edit" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="index.php?action=events_delete&id_event=<?php echo $row['id_event']; ?>" class="icon-btn icon-delete" title="Supprimer" onclick='return confirm("Êtes-vous sûr de vouloir supprimer cet événement ?")'>
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4">Aucun événement trouvé</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($totalPages > 1): ?>
                <div class="pagination">
                    <a href="<?php echo buildUrl(1); ?>" class="page-btn <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                        <i class="fas fa-angle-double-left"></i>
                    </a>
                    <a href="<?php echo buildUrl($page - 1); ?>" class="page-btn <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                        <i class="fas fa-angle-left"></i>
                    </a>
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    for($i = $startPage; $i <= $endPage; $i++): ?>
                        <a href="<?php echo buildUrl($i); ?>" class="page-btn <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    <a href="<?php echo buildUrl($page + 1); ?>" class="page-btn <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                        <i class="fas fa-angle-right"></i>
                    </a>
                    <a href="<?php echo buildUrl($totalPages); ?>" class="page-btn <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                        <i class="fas fa-angle-double-right"></i>
                    </a>
                </div>
                <?php endif; ?>

                <div class="info-text">
                    <i class="fas fa-info-circle"></i>
                    Affichage de <?php echo min($limit, $totalRows - $start); ?> événement(s) sur <?php echo $totalRows; ?> au total
                    (Page <?php echo $page; ?> sur <?php echo max(1, $totalPages); ?>)
                </div>
            </div>
        </main>
    </div>
</body>
</html>
