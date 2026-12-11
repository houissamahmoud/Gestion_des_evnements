<?php $currentPage = 'organisateurs'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Organisateurs - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/index_admin.css">
    <link rel="stylesheet" href="css/form_admin.css">
    <style>
.container { max-width: 1400px; padding: 25px; }
.btn-add { background: #0d6efd; color: white; padding: 12px 25px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.3s; text-decoration: none; }
.btn-add:hover { background: #084298; transform: translateY(-2px); text-decoration: none; color: white; }
.filters { margin-bottom: 20px; }
.filters-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; align-items: center; }
.filter-input { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
.filter-btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; background: #007bff; color: white; display: inline-flex; align-items: center; gap: 5px; }
.table-responsive { overflow-x: auto; border-radius: 8px; border: 1px solid #e0e0e0; }
table { width: 100%; border-collapse: collapse; min-width: 900px; }
th { background: #0d6efd; color: white; font-weight: 600; padding: 15px 10px; text-align: left; font-size: 14px; }
td { padding: 12px 10px; border-bottom: 1px solid #e0e0e0; font-size: 14px; }
tr:hover { background: #f5f5f5; }
.role-badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; }
.role-admin { background: #f05d5d; color: white; }
.role-organisateur { background: #5765e4; color: white; }
.pagination { display: flex; justify-content: center; gap: 5px; margin: 20px 0; }
.page-link { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #007bff; }
.page-link.active { background: #007bff; color: white; border-color: #007bff; }
.page-link:hover { background: #e9ecef; }
.results-info { text-align: center; color: #6c757d; font-size: 14px; }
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
                    <h1><i class="fas fa-user-tie"></i> Gestion des Organisateurs</h1>
                    <a href="index.php?action=organisateurs_add" class="btn-add"><i class="fas fa-plus"></i> Ajouter un organisateur</a>
                </div>
                <?php
                function buildOrganisateurUrl($newPage) {
                    $params = $_GET; $params['page'] = $newPage;
                    return 'index.php?' . http_build_query($params);
                }
                ?>
                <form method="GET" action="index.php" class="filters">
                    <input type="hidden" name="action" value="organisateurs">
                    <div class="filters-grid">
                        <input type="text" class="filter-input" placeholder="Rechercher par nom..." name="searchNom" value="<?php echo htmlspecialchars($searchNom); ?>">
                        <input type="text" class="filter-input" placeholder="Rechercher par prénom..." name="searchPrenom" value="<?php echo htmlspecialchars($searchPrenom); ?>">
                        <input type="email" class="filter-input" placeholder="Rechercher par email..." name="searchEmail" value="<?php echo htmlspecialchars($searchEmail); ?>">
                        <button type="submit" class="filter-btn"><i class="fas fa-search"></i> Filtrer</button>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Nom</th><th>Prénom</th><th>Département</th><th>Email</th><th>Rôle</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php if($stmt->rowCount() > 0): ?>
                                <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['nom']); ?></td>
                                    <td><?php echo htmlspecialchars($row['prenom']); ?></td>
                                    <td><?php echo htmlspecialchars($row['departement']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><span class="role-badge role-<?php echo $row['role']; ?>"><?php echo ucfirst($row['role']); ?></span></td>
                                    <td class="actions">
                                    <a href="index.php?action=organisateurs_details&id=<?php echo $row['id_org']; ?>" class="icon-btn icon-view" title="Détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    <a href="index.php?action=organisateurs_modify&id=<?php echo $row['id_org']; ?>" class="icon-btn icon-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                    </a>
                                        <a href="index.php?action=organisateurs_delete&id=<?php echo $row['id_org']; ?>" class="icon-btn icon-delete" title="Supprimer" onclick='return confirm("Êtes-vous sûr ?")'>
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">Aucun organisateur trouvé</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if($totalPages > 1): ?>
                <div class="pagination">
                    <?php if($page > 1): ?><a href="<?php echo buildOrganisateurUrl(1); ?>" class="page-link"><i class="fas fa-angle-double-left"></i></a><?php endif; ?>
                    <?php for($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
                        <a href="<?php echo buildOrganisateurUrl($i); ?>" class="page-link <?php echo $i==$page?'active':''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    <?php if($page < $totalPages): ?><a href="<?php echo buildOrganisateurUrl($totalPages); ?>" class="page-link"><i class="fas fa-angle-double-right"></i></a><?php endif; ?>
                </div>
                <?php endif; ?>
                <div class="results-info">Affichage <?php echo ($start+1); ?> - <?php echo min($start+$limit,$totalRows); ?> sur <?php echo $totalRows; ?> organisateurs</div>
            </div>
        </main>
    </div>
</body>
</html>
