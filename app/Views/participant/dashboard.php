<?php $currentPage = 'dashboard'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - ISET Kélibia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0d6efd;
            --secondary: #6c757d;
            --success: #198754;
            --info: #0dcaf0;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #212529;
            --bg: #f4f7fe;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background-color: var(--bg); color: var(--dark); }
        
        .layout { display: flex; min-height: 100vh; }
        .main-content { flex: 1; margin-left: 280px; padding: 30px; }

        .header { margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 1.8rem; font-weight: 700; color: #1b2559; }
        .welcome-msg { color: #4b5563; font-size: 0.9rem; }

        .grid { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }

        .card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; margin-bottom: 30px; }
        .card-title { font-size: 1.2rem; font-weight: 700; margin-bottom: 20px; color: #1b2559; display: flex; align-items: center; gap: 10px; }
        .card-title i { color: var(--primary); }

        /* My Events Style */
        .event-list { display: flex; flex-direction: column; gap: 15px; }
        .event-item { display: flex; align-items: center; padding: 15px; border-radius: 15px; background: #f8f9ff; transition: all 0.3s; }
        .event-item:hover { transform: scale(1.02); background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        
        .event-icon { width: 50px; height: 50px; border-radius: 12px; background: white; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: var(--primary); box-shadow: 0 4px 10px rgba(13,110,253,0.1); margin-right: 15px; }
        .event-details { flex: 1; }
        .event-details h4 { font-size: 1rem; color: #1b2559; margin-bottom: 4px; }
        .event-details p { font-size: 0.8rem; color: #4b5563; }
        
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .status-upcoming { background: #e7faf3; color: #05cd99; }

        /* Recent/Suggested Events */
        .suggested-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .suggested-card { background: white; border-radius: 15px; padding: 20px; border: 1px solid #e9edf7; transition: all 0.3s; }
        .suggested-card:hover { border-color: var(--primary); transform: translateY(-5px); }
        .suggested-card h5 { margin-bottom: 10px; font-size: 0.95rem; }
        .btn-view { display: block; width: 100%; padding: 10px; background: var(--bg); color: var(--primary); text-align: center; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 0.85rem; margin-top: 15px; transition: 0.3s; }
        .btn-view:hover { background: var(--primary); color: white; }

        .empty-state { text-align: center; padding: 40px; color: #4b5563; }
        .empty-state i { font-size: 3rem; margin-bottom: 15px; opacity: 0.3; }

        @media (max-width: 1200px) { .grid { grid-template-columns: 1fr; } }
        @media (max-width: 768px) { .main-content { margin-left: 80px; } }
    </style>
</head>
<body>
    <div class="layout">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header class="header">
                <div>
                    <h1>Bonjour, <?php echo htmlspecialchars($_SESSION['participant']['prenom']); ?> ! 👋</h1>
                    <p class="welcome-msg">Ravi de vous revoir. Voici vos activités récentes.</p>
                </div>
            </header>

            <div class="grid">
                <!-- My Participations -->
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-ticket-alt"></i> Mes Événements
                    </div>
                    <div class="event-list">
                        <?php if (empty($myEvents)): ?>
                            <div class="empty-state">
                                <i class="fas fa-calendar-times"></i>
                                <p>Vous n'êtes inscrit à aucun événement pour le moment.</p>
                                <a href="index.php?action=events_participant" class="btn-view" style="width: auto; display: inline-block; margin-top: 15px; padding: 10px 25px;">Découvrir les événements</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($myEvents as $event): ?>
                                <div class="event-item">
                                    <div class="event-icon">
                                        <i class="fas fa-calendar-day"></i>
                                    </div>
                                    <div class="event-details">
                                        <h4><?php echo htmlspecialchars($event['titre']); ?></h4>
                                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['lieu']); ?> | <i class="fas fa-clock"></i> <?php echo date('d/m/Y', strtotime($event['date_debut'])); ?></p>
                                    </div>
                                    <span class="status-badge status-upcoming">Confirmé</span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Profile / Quick Stats -->
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-user-circle"></i> Mon Profil
                    </div>
                    <div style="text-align: center; padding: 10px 0;">
                        <div style="font-size: 1.1rem; font-weight: 700; margin-bottom: 5px;"><?php echo htmlspecialchars($_SESSION['participant']['prenom'] . ' ' . $_SESSION['participant']['nom']); ?></div>
                        <div style="color: #4b5563; font-size: 0.9rem; margin-bottom: 20px;"><?php echo htmlspecialchars($_SESSION['participant']['email']); ?></div>
                        
                        <div style="display: flex; justify-content: space-around; background: #f8f9ff; padding: 15px; border-radius: 15px;">
                            <div>
                                <div style="font-size: 1.2rem; font-weight: 700; color: var(--primary);"><?php echo count($myEvents); ?></div>
                                <div style="font-size: 0.75rem; color: #a3aed0;">Événements</div>
                            </div>
                            <div style="border-left: 1px solid #e9edf7;"></div>
                            <div>
                                <div style="font-size: 1.2rem; font-weight: 700; color: var(--primary);"><?php echo htmlspecialchars($_SESSION['participant']['departement']); ?></div>
                                <div style="font-size: 0.75rem; color: #a3aed0;">Département</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Suggestions -->
                <div class="card" style="grid-column: 1 / -1;">
                    <div class="card-title">
                        <i class="fas fa-star"></i> Événements à ne pas manquer
                    </div>
                    <div class="suggested-grid">
                        <?php foreach ($recentEvents as $event): ?>
                            <div class="suggested-card">
                                <h5><?php echo htmlspecialchars($event['titre']); ?></h5>
                                <p style="font-size: 0.8rem; color: #a3aed0;"><i class="fas fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($event['date_debut'])); ?></p>
                                <p style="font-size: 0.8rem; color: #a3aed0;"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['lieu']); ?></p>
                                <a href="index.php?action=events_participant" class="btn-view">En savoir plus</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
