<!-- Sidebar partagée pour toutes les pages organisateurs -->
<aside class="sidebar">
    <div class="sidebar-header">
        <img src="photo/iset.jpg" alt="ISET Kélibia" class="logo">
        <h3>ISET Kélibia</h3>
        <p>Organisation</p>
    </div>
    
    <nav class="sidebar-nav">
        <a href="index.php?action=dashboard_organisateur" class="<?php echo ($currentPage ?? '') === 'dashboard_organisateur' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Tableau de bord</span>
        </a>

        <a href="index.php?action=events_organisateur" class="<?php echo ($currentPage ?? '') === 'events_organisateur' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt"></i>
            <span>Événements</span>
        </a>

        <a href="index.php?action=logout" class="logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Déconnexion</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <div>
                <p class="user-name"><?php echo htmlspecialchars(($_SESSION['organisateur']['prenom'] ?? '') . ' ' . ($_SESSION['organisateur']['nom'] ?? '')); ?></p>
                <p class="user-role">Organisateur</p>
            </div>
        </div>
    </div>
</aside>
