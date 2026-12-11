<?php $currentPage = 'events'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorer les Événements - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0d6efd;
            --bg: #f4f7fe;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background-color: var(--bg); }
        
        .layout { display: flex; min-height: 100vh; }
        .main-content { flex: 1; margin-left: 280px; padding: 30px; }

        .header { margin-bottom: 30px; }
        .header h1 { font-size: 1.8rem; font-weight: 700; color: #1b2559; margin-bottom: 10px; }

        /* Filter Section */
        .filter-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
        }
        .filter-form {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .filter-group { flex: 1; min-width: 200px; }
        .filter-group label { display: block; font-size: 0.8rem; font-weight: 700; color: #1b2559; margin-bottom: 8px; }
        .filter-group input, .filter-group select {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: 1px solid #e9edf7;
            outline: none;
            font-family: inherit;
        }
        .btn-filter {
            padding: 12px 25px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-filter:hover { background: #0b5ed7; box-shadow: 0 5px 15px rgba(13,110,253,0.3); }

        /* Events Grid */
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }
        .event-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            border: 1px solid #f8f9ff;
        }
        .event-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        
        .event-header {
            height: 120px;
            background: linear-gradient(135deg, #0d6efd 0%, #00d2ff 100%);
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .event-type {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 4px 12px;
            border-radius: 10px;
            font-size: 0.75rem;
            width: fit-content;
            backdrop-filter: blur(5px);
        }
        .event-date-badge {
            position: absolute;
            bottom: -15px;
            right: 20px;
            background: white;
            padding: 8px 15px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .event-date-badge .day { display: block; font-weight: 800; font-size: 1.2rem; color: var(--primary); line-height: 1; }
        .event-date-badge .month { font-size: 0.7rem; text-transform: uppercase; color: #a3aed0; }

        .event-body { padding: 30px 20px 20px; flex: 1; }
        .event-title { font-size: 1.1rem; font-weight: 700; color: #1b2559; margin-bottom: 12px; min-height: 2.8rem; }
        .event-info { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
        .info-item { display: flex; align-items: center; gap: 8px; color: #4b5563; font-size: 0.85rem; }
        .info-item i { color: var(--primary); width: 16px; }

        .event-footer { padding: 15px 20px; border-top: 1px solid #f8f9ff; display: flex; justify-content: space-between; align-items: center; }
        .places-left { font-size: 0.8rem; font-weight: 700; color: #1b2559; }
        .places-left span { color: var(--primary); }

        .btn-participate {
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #0b5ed7; transform: scale(1.05); }
        .btn-outline { border: 2px solid #e9edf7; color: #4b5563; cursor: not-allowed; }
        .btn-registered { background: #e7faf3; color: #05cd99; cursor: default; }

        /* Alerts */
        .alert { padding: 15px 20px; border-radius: 15px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-weight: 600; }
        .alert-success { background: #e7faf3; color: #05cd99; }
        .alert-info { background: #e8f5ff; color: #0d6efd; }
        .alert-error { background: #fff5f5; color: #ff5b5c; }

        .pagination { margin-top: 40px; display: flex; justify-content: center; gap: 10px; }
        .page-link { padding: 8px 15px; background: white; border-radius: 10px; text-decoration: none; color: #1b2559; font-weight: 700; transition: 0.3s; border: 1px solid #e9edf7; }
        .page-link:hover, .page-link.active { background: var(--primary); color: white; border-color: var(--primary); }

        @media (max-width: 768px) { .main-content { margin-left: 80px; } }
    </style>
</head>
<body>
    <div class="layout">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header class="header">
                <h1>Explorer les Événements</h1>
                <p style="color: #a3aed0;">Découvrez et participez aux prochaines activités à l'ISET Kélibia.</p>
            </header>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['info'])): ?>
                <div class="alert alert-info"><i class="fas fa-info-circle"></i> <?php echo $_SESSION['info']; unset($_SESSION['info']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <!-- Filters -->
            <div class="filter-card">
                <form action="index.php" method="GET" class="filter-form">
                    <input type="hidden" name="action" value="events_participant">
                    
                    <div class="filter-group">
                        <label>Rechercher</label>
                        <input type="text" name="searchTitre" placeholder="Titre de l'événement..." value="<?php echo htmlspecialchars($searchTitre); ?>">
                    </div>
                    
                    <div class="filter-group">
                        <label>Type</label>
                        <select name="filterType">
                            <option value="">Tous les types</option>
                            <option value="Conférence" <?php echo $filterType == 'Conférence' ? 'selected' : ''; ?>>Conférence</option>
                            <option value="Atelier" <?php echo $filterType == 'Atelier' ? 'selected' : ''; ?>>Atelier</option>
                            <option value="Compétition" <?php echo $filterType == 'Compétition' ? 'selected' : ''; ?>>Compétition</option>
                            <option value="Culturel" <?php echo $filterType == 'Culturel' ? 'selected' : ''; ?>>Culturel</option>
                            <option value="Sportif" <?php echo $filterType == 'Sportif' ? 'selected' : ''; ?>>Sportif</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                    <a href="index.php?action=events_participant" class="btn-filter" style="background: #f4f7fe; color: #1b2559; text-decoration: none;">
                        Réinitialiser
                    </a>
                </form>
            </div>

            <!-- Events List -->
            <div class="events-grid">
                <?php if (empty($events)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                        <i class="fas fa-search" style="font-size: 3rem; color: #e9edf7; margin-bottom: 20px;"></i>
                        <p style="color: #a3aed0;">Aucun événement ne correspond à votre recherche.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                        <div class="event-card">
                            <div class="event-header">
                                <span class="event-type"><?php echo htmlspecialchars($event['type_event']); ?></span>
                                <div class="event-date-badge">
                                    <span class="day"><?php echo date('d', strtotime($event['date_debut'])); ?></span>
                                    <span class="month"><?php echo date('M', strtotime($event['date_debut'])); ?></span>
                                </div>
                            </div>
                            <div class="event-body">
                                <h3 class="event-title"><?php echo htmlspecialchars($event['titre']); ?></h3>
                                <div class="event-info">
                                    <div class="info-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?php echo htmlspecialchars($event['lieu']); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-user-tie"></i>
                                        <span>Organisé par : <?php echo htmlspecialchars($event['organisateur']); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-clock"></i>
                                        <span>De <?php echo date('H:i', strtotime($event['date_debut'])); ?> à <?php echo date('H:i', strtotime($event['date_fin'])); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="event-footer">
                                <div class="places-left">
                                    <i class="fas fa-users"></i> Max: <span><?php echo $event['capacite_max']; ?></span>
                                </div>
                                
                                <?php if ($event['is_registered']): ?>
                                    <span class="btn-participate btn-registered">
                                        <i class="fas fa-check"></i> Inscrit
                                    </span>
                                <?php else: ?>
                                    <a href="index.php?action=participer&id_event=<?php echo $event['id_event']; ?>" class="btn-participate btn-primary">
                                        Participer
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="index.php?action=events_participant&page=<?php echo $i; ?>&searchTitre=<?php echo urlencode($searchTitre); ?>&filterType=<?php echo urlencode($filterType); ?>" 
                           class="page-link <?php echo $page == $i ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
