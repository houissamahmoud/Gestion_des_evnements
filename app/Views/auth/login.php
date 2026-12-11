<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Connexion - ISET Kélibia Événements</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
 
  :root {
    --blue: #0d6efd;
    --blue-dark: #0b5ed7;
    --blue-light: #e8f0fe;
    --text: #1a1a2e;
    --muted: #4b5563;
    --border: #e5e7eb;
    --bg: #f7f8fc;
    --white: #ffffff;
    --error: #ef4444;
    --radius: 14px;
  }
 
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    min-height: 100vh;
    display: flex;
    align-items: stretch;
    overflow: hidden;
  }
 
  /* Left panel */
  .left-panel {
    flex: 1;
    background: linear-gradient(145deg, #0d6efd 0%, #1a3a6e 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 40px;
    position: relative;
    overflow: hidden;
  }
 
  .left-panel::before {
    content: '';
    position: absolute;
    width: 500px; height: 500px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    top: -150px; left: -150px;
  }
 
  .left-panel::after {
    content: '';
    position: absolute;
    width: 350px; height: 350px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    bottom: -100px; right: -100px;
  }
 
  .left-panel .logo-wrap {
    width: 110px; height: 110px;
    border-radius: 50%;
    border: 3px solid rgba(255,255,255,0.4);
    overflow: hidden;
    margin-bottom: 28px;
    background: white;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    animation: fadeDown 0.7s ease both;
  }
 
  .left-panel .logo-wrap img {
    width: 100%; height: 100%; object-fit: cover;
  }
 
  .left-panel .logo-wrap .logo-placeholder {
    font-size: 2.5rem; color: var(--blue);
  }
 
  .left-panel h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: white;
    text-align: center;
    margin-bottom: 12px;
    animation: fadeDown 0.7s 0.1s ease both;
  }
 
  .left-panel p {
    color: rgba(255,255,255,0.75);
    text-align: center;
    font-size: 0.95rem;
    line-height: 1.6;
    max-width: 280px;
    animation: fadeDown 0.7s 0.2s ease both;
  }
 
  .features {
    margin-top: 40px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    width: 100%;
    max-width: 300px;
    animation: fadeDown 0.7s 0.3s ease both;
  }
 
  .feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    color: rgba(255,255,255,0.85);
    font-size: 0.88rem;
  }
 
  .feature-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: rgba(255,255,255,0.15);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
  }
 
  /* Right panel */
  .right-panel {
    width: 480px;
    background: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 50px 50px;
    box-shadow: -10px 0 40px rgba(0,0,0,0.06);
    animation: slideIn 0.6s ease both;
  }
 
  .form-wrap { width: 100%; }
 
  .form-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem;
    color: var(--text);
    margin-bottom: 6px;
  }
 
  .form-subtitle {
    color: var(--text);
    font-size: 0.88rem;
    margin-bottom: 36px;
    opacity: 0.8;
  }
 
  .alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: var(--error);
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 0.83rem;
    margin-bottom: 20px;
    display: flex; align-items: center; gap: 8px;
  }
 
  .field {
    margin-bottom: 20px;
  }
 
  label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 7px;
    letter-spacing: 0.02em;
    opacity: 0.9;
  }
 
  .input-wrap {
    position: relative;
  }
 
  .input-wrap .icon {
    position: absolute;
    left: 14px; top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 0.9rem;
    pointer-events: none;
  }
 
  input {
    width: 100%;
    padding: 12px 14px 12px 40px;
    font-size: 0.88rem;
    font-family: 'DM Sans', sans-serif;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    background: var(--bg);
    color: var(--text);
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    outline: none;
  }
 
  input:focus {
    border-color: var(--blue);
    background: white;
    box-shadow: 0 0 0 4px rgba(13,110,253,0.1);
  }
 
  input::placeholder { color: #b0b7c3; }
 
  .eye-btn {
    position: absolute;
    right: 14px; top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #9ca3af;
    font-size: 0.88rem;
    background: none;
    border: none;
    padding: 0;
    transition: color 0.2s;
  }
 
  .eye-btn:hover { color: var(--blue); }
 
  small.err {
    color: var(--error);
    font-size: 0.72rem;
    display: block;
    margin-top: 5px;
    min-height: 16px;
  }
 
  .btn-submit {
    width: 100%;
    padding: 13px;
    background: var(--blue);
    color: white;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.93rem;
    font-weight: 600;
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    margin-top: 6px;
    letter-spacing: 0.02em;
    display: flex; align-items: center; justify-content: center; gap: 8px;
  }
 
  .btn-submit:hover {
    background: var(--blue-dark);
    box-shadow: 0 6px 20px rgba(13,110,253,0.3);
    transform: translateY(-1px);
  }
 
  .btn-submit:active { transform: translateY(0); }
 
  .register-link {
    text-align: center;
    font-size: 0.82rem;
    color: var(--muted);
    margin-top: 24px;
  }
 
  .register-link a {
    color: var(--blue);
    text-decoration: none;
    font-weight: 600;
  }
 
  .register-link a:hover { text-decoration: underline; }
 
  .divider {
    display: flex; align-items: center; gap: 12px;
    margin: 24px 0;
    color: var(--muted);
    font-size: 0.78rem;
  }
 
  .divider::before, .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
  }
 
  /* Animations */
  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-20px); }
    to   { opacity: 1; transform: translateY(0); }
  }
 
  @keyframes slideIn {
    from { opacity: 0; transform: translateX(30px); }
    to   { opacity: 1; transform: translateX(0); }
  }
 
  /* Responsive */
  @media (max-width: 820px) {
    body { flex-direction: column; overflow: auto; }
    .left-panel { padding: 40px 30px; min-height: auto; }
    .left-panel h1 { font-size: 1.5rem; }
    .features { display: none; }
    .right-panel { width: 100%; padding: 40px 30px; box-shadow: none; }
  }
</style>
</head>
<body>
 
  <!-- Left decorative panel -->
  <div class="left-panel">
    <div class="logo-wrap">
      <span class="logo-placeholder"><i class="fas fa-university"></i></span>
    </div>
    <h1>ISET Kélibia</h1>
    <p>Plateforme de gestion des événements académiques et professionnels</p>
 
    <div class="features">
      <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
        <span>Gérez vos événements facilement</span>
      </div>
      <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-users"></i></div>
        <span>Suivez vos participants en temps réel</span>
      </div>
      <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
        <span>Tableau de bord complet</span>
      </div>
    </div>
  </div>
 
  <!-- Right form panel -->
  <div class="right-panel">
    <div class="form-wrap">
      <h2 class="form-title">Bon retour 👋</h2>
      <p class="form-subtitle">Connectez-vous à votre compte pour continuer</p>
 
      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert-error">
          <i class="fas fa-exclamation-circle"></i>
          <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
      <?php endif; ?>
 
      <form action="index.php?action=login_traitement" method="POST" onsubmit="return verifierFormulaire()">
 
        <div class="field">
          <label for="email">Adresse email</label>
          <div class="input-wrap">
            <i class="fas fa-envelope icon"></i>
            <input type="email" name="email" id="email" placeholder="exemple@iset.tn"
              value="<?php echo htmlspecialchars($_SESSION['email_saisi'] ?? ''); unset($_SESSION['email_saisi']); ?>" required />
          </div>
          <small class="err" id="emailError"></small>
        </div>
 
        <div class="field">
          <label for="password">Mot de passe</label>
          <div class="input-wrap">
            <i class="fas fa-lock icon"></i>
            <input type="password" name="mdp" id="password" placeholder="••••••••" required />
            <button type="button" class="eye-btn" onclick="togglePassword()" tabindex="-1">
              <i class="fas fa-eye" id="eyeIcon"></i>
            </button>
          </div>
          <small class="err" id="passwordError"></small>
        </div>
 
        <button type="submit" class="btn-submit">
          <i class="fas fa-sign-in-alt"></i> Se connecter
        </button>
      </form>
 
      <div class="divider">ou</div>
 
      <p class="register-link">
        Pas encore inscrit ? <a href="index.php?action=inscription_participants">Créer un compte</a>
      </p>
    </div>
  </div>
 
<script>
function verifierFormulaire() {
  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;
  const emailError = document.getElementById("emailError");
  const passwordError = document.getElementById("passwordError");
 
  emailError.textContent = "";
  passwordError.textContent = "";
 
  const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  let valid = true;
 
  if (!regexEmail.test(email)) {
    emailError.textContent = "Adresse email invalide";
    valid = false;
  }
 
  if (password.length < 6) {
    passwordError.textContent = "Le mot de passe doit contenir au moins 6 caractères";
    valid = false;
  }
 
  return valid;
}
 
function togglePassword() {
  const p = document.getElementById("password");
  const icon = document.getElementById("eyeIcon");
  if (p.type === "password") {
    p.type = "text";
    icon.className = "fas fa-eye-slash";
  } else {
    p.type = "password";
    icon.className = "fas fa-eye";
  }
}
</script>
</body>
</html>