<!-- Sidebar partagée pour toutes les pages admin -->
<aside class="sidebar">
    <div class="sidebar-header">
        <img src="photo/iset.jpg" alt="ISET Kélibia" class="logo">
        <h3>ISET Kélibia</h3>
        <p>Administration</p>
    </div>
    
    <nav class="sidebar-nav">
        <a href="index.php?action=dashboard" class="<?php echo ($currentPage ?? '') === 'dashboard' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Tableau de bord</span>
        </a>

        <a href="index.php?action=events" class="<?php echo ($currentPage ?? '') === 'events' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt"></i>
            <span>Événements</span>
        </a>

        <a href="index.php?action=organisateurs" class="<?php echo ($currentPage ?? '') === 'organisateurs' ? 'active' : ''; ?>">
            <i class="fas fa-user-tie"></i>
            <span>Organisateurs</span>
        </a>

        <a href="index.php?action=participants" class="<?php echo ($currentPage ?? '') === 'participants' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Participants</span>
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
                <p class="user-name"><?php echo htmlspecialchars(($_SESSION['admin']['prenom'] ?? '') . ' ' . ($_SESSION['admin']['nom'] ?? '')); ?></p>
                <p class="user-role">Administrateur</p>
            </div>
        </div>
    </div>
</aside>
