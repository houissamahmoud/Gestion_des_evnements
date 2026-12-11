<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo-wrap">
            <img src="photo/iset.jpg" alt="ISET Kélibia" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
        </div>
        <h3>ISET Kélibia</h3>
        <p>Espace Participant</p>
    </div>
    
    <nav class="sidebar-nav">
        <a href="index.php?action=dashboard_participant" class="<?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
            <i class="fas fa-th-large"></i> <span>Tableau de bord</span>
        </a>
        <a href="index.php?action=events_participant" class="<?php echo $currentPage === 'events' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt"></i> <span>Événements</span>
        </a>
        <a href="index.php?action=logout" class="logout">
            <i class="fas fa-sign-out-alt"></i> <span>Déconnexion</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <div>
                <div class="user-name"><?php echo htmlspecialchars($_SESSION['participant']['prenom'] . ' ' . $_SESSION['participant']['nom']); ?></div>
                <div class="user-role">Étudiant / Participant</div>
            </div>
        </div>
    </div>
</aside>

<style>
.sidebar {
    width: 280px;
    background: #0d6efd;
    color: white;
    display: flex;
    flex-direction: column;
    position: fixed;
    height: 100vh;
    box-shadow: 4px 0 10px rgba(0,0,0,0.1);
}

.sidebar-header {
    padding: 40px 20px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.logo-wrap {
    width: 70px;
    height: 70px;
    background: white;
    color: #0d6efd;
    border-radius: 50%;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    overflow: hidden;
}

.sidebar-header h3 {
    font-size: 1.2rem;
    font-weight: 600;
}

.sidebar-header p {
    font-size: 0.85rem;
    opacity: 0.7;
}

.sidebar-nav {
    flex: 1;
    padding: 30px 0;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    padding: 14px 25px;
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: all 0.3s;
}

.sidebar-nav a:hover {
    background: rgba(255,255,255,0.1);
    color: white;
}

.sidebar-nav a.active {
    background: rgba(255,255,255,0.2);
    color: white;
    border-left: 5px solid white;
}

.sidebar-nav a i {
    width: 30px;
    font-size: 1.2rem;
}

.sidebar-footer {
    padding: 20px;
    background: rgba(0,0,0,0.1);
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.user-info i {
    font-size: 2.5rem;
}

.user-name {
    font-weight: 600;
    font-size: 0.95rem;
}

.user-role {
    font-size: 0.8rem;
    opacity: 0.7;
}

@media (max-width: 768px) {
    .sidebar { width: 80px; }
    .sidebar-header h3, .sidebar-header p, .sidebar-nav span, .user-info div { display: none; }
}
</style>
