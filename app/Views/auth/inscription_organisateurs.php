<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Inscription Organisateur - ISET Kélibia Événements</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

  :root {
    --blue: #0d6efd;
    --blue-dark: #0b5ed7;
    --blue-light: #e8f0fe;
    --text: #1a1a2e;
    --muted: #6b7280;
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
    width: 520px;
    background: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 50px;
    box-shadow: -10px 0 40px rgba(0,0,0,0.06);
    animation: slideIn 0.6s ease both;
    overflow-y: auto;
  }

  .form-wrap { width: 100%; }

  .form-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: var(--text);
    margin-bottom: 4px;
  }

  .form-subtitle {
    color: var(--muted);
    font-size: 0.88rem;
    margin-bottom: 28px;
  }

  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 16px;
  }

  .field {
    margin-bottom: 16px;
  }

  .field.full { grid-column: 1 / -1; }

  label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 6px;
    letter-spacing: 0.02em;
  }

  label .req { color: var(--error); margin-left: 2px; }

  .input-wrap {
    position: relative;
  }

  .input-wrap .icon {
    position: absolute;
    left: 13px; top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 0.85rem;
    pointer-events: none;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"],
  select {
    width: 100%;
    padding: 11px 13px 11px 38px;
    font-size: 0.86rem;
    font-family: 'DM Sans', sans-serif;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    background: var(--bg);
    color: var(--text);
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    outline: none;
    appearance: none;
  }

  input:focus, select:focus {
    border-color: var(--blue);
    background: white;
    box-shadow: 0 0 0 4px rgba(13,110,253,0.1);
  }

  input::placeholder { color: #b0b7c3; }

  select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 12px;
    padding-right: 36px;
  }

  .eye-btn {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #9ca3af;
    font-size: 0.85rem;
    background: none;
    border: none;
    padding: 0;
    transition: color 0.2s;
  }

  .eye-btn:hover { color: var(--blue); }

  small.err {
    color: var(--error);
    font-size: 0.71rem;
    display: block;
    margin-top: 4px;
    min-height: 15px;
  }

  /* Radio sexe */
  .radio-group {
    display: flex;
    gap: 16px;
    margin-top: 2px;
  }

  .radio-option {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-size: 0.86rem;
    font-weight: 500;
    color: var(--text);
  }

  .radio-option input[type="radio"] {
    appearance: none;
    width: 18px; height: 18px;
    border: 2px solid var(--border);
    border-radius: 50%;
    padding: 0;
    margin: 0;
    cursor: pointer;
    transition: all 0.2s;
    background: white;
    flex-shrink: 0;
  }

  .radio-option input[type="radio"]:checked {
    border-color: var(--blue);
    background: var(--blue);
    box-shadow: inset 0 0 0 3px white;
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
    margin-top: 4px;
    letter-spacing: 0.02em;
    display: flex; align-items: center; justify-content: center; gap: 8px;
  }

  .btn-submit:hover {
    background: var(--blue-dark);
    box-shadow: 0 6px 20px rgba(13,110,253,0.3);
    transform: translateY(-1px);
  }

  .btn-submit:active { transform: translateY(0); }

  .links {
    text-align: center;
    font-size: 0.82rem;
    color: var(--muted);
    margin-top: 18px;
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .links a {
    color: var(--blue);
    text-decoration: none;
    font-weight: 600;
  }

  .links a:hover { text-decoration: underline; }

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
  @media (max-width: 900px) {
    body { flex-direction: column; overflow: auto; }
    .left-panel { padding: 40px 30px; min-height: auto; }
    .left-panel h1 { font-size: 1.5rem; }
    .features { display: none; }
    .right-panel { width: 100%; padding: 36px 28px; box-shadow: none; }
    .form-grid { grid-template-columns: 1fr; }
    .field.full { grid-column: 1; }
  }
</style>
</head>
<body>

  <!-- Left panel -->
  <div class="left-panel">
    <div class="logo-wrap">
      <span class="logo-placeholder"><i class="fas fa-university"></i></span>
    </div>
    <h1>ISET Kélibia</h1>
    <p>Rejoignez la plateforme de gestion des événements académiques et professionnels</p>

    <div class="features">
      <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-calendar-plus"></i></div>
        <span>Créez et gérez vos événements</span>
      </div>
      <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-users"></i></div>
        <span>Suivez vos participants</span>
      </div>
      <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
        <span>Accédez à votre tableau de bord</span>
      </div>
    </div>
  </div>

  <!-- Right form panel -->
  <div class="right-panel">
    <div class="form-wrap">
      <h2 class="form-title">Créer un compte 🎓</h2>
      <p class="form-subtitle">Remplissez le formulaire pour vous inscrire comme organisateur</p>

      <?php if (isset($_SESSION['error'])): ?>
        <div style="background: #fef2f2; border: 1px solid #fecaca; color: #ef4444; padding: 12px; border-radius: 10px; font-size: 0.85rem; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
          <i class="fas fa-exclamation-circle"></i>
          <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
      <?php endif; ?>

      <form action="index.php?action=inscription_organisateurs_traitement" method="POST" onsubmit="return verifierFormulaire()">
        <div class="form-grid">

          <!-- Nom du club -->
          <div class="field full">
            <label>Nom du club <span class="req">*</span></label>
            <div class="input-wrap">
              <i class="fas fa-building icon"></i>
              <input type="text" name="nom_club" placeholder="Nom de votre club" required />
            </div>
          </div>

          <!-- Nom -->
          <div class="field">
            <label>Nom <span class="req">*</span></label>
            <div class="input-wrap">
              <i class="fas fa-user icon"></i>
              <input type="text" name="nom" placeholder="Votre nom" required />
            </div>
          </div>

          <!-- Prénom -->
          <div class="field">
            <label>Prénom <span class="req">*</span></label>
            <div class="input-wrap">
              <i class="fas fa-user icon"></i>
              <input type="text" name="prenom" placeholder="Votre prénom" required />
            </div>
          </div>

          <!-- Département -->
          <div class="field full">
            <label>Département <span class="req">*</span></label>
            <div class="input-wrap">
              <i class="fas fa-graduation-cap icon"></i>
              <select name="departement" required>
                <option value="">Sélectionnez...</option>
                <option value="IT">IT</option>
                <option value="GP">GP</option>
                <option value="GM">GM</option>
              </select>
            </div>
          </div>

          <!-- Email -->
          <div class="field full">
            <label>Adresse email <span class="req">*</span></label>
            <div class="input-wrap">
              <i class="fas fa-envelope icon"></i>
              <input type="email" name="email" id="email" placeholder="exemple@iset.tn" required />
            </div>
            <small class="err" id="emailError"></small>
          </div>

          <!-- Mot de passe -->
          <div class="field">
            <label>Mot de passe <span class="req">*</span></label>
            <div class="input-wrap">
              <i class="fas fa-lock icon"></i>
              <input type="password" id="password" name="mdp" placeholder="••••••••" required />
              <button type="button" class="eye-btn" onclick="togglePass('password','eyeIcon1')" tabindex="-1">
                <i class="fas fa-eye" id="eyeIcon1"></i>
              </button>
            </div>
            <small class="err" id="passwordError"></small>
          </div>

          <!-- Confirmer mot de passe -->
          <div class="field">
            <label>Confirmer <span class="req">*</span></label>
            <div class="input-wrap">
              <i class="fas fa-lock icon"></i>
              <input type="password" id="confirmPassword" name="confirm_mdp" placeholder="••••••••" required />
              <button type="button" class="eye-btn" onclick="togglePass('confirmPassword','eyeIcon2')" tabindex="-1">
                <i class="fas fa-eye" id="eyeIcon2"></i>
              </button>
            </div>
            <small class="err" id="confirmError"></small>
          </div>

          <!-- Sexe -->
          <div class="field full">
            <label>Sexe <span class="req">*</span></label>
            <div class="radio-group">
              <label class="radio-option">
                <input type="radio" name="sexe" value="homme" required />
                <span>Homme</span>
              </label>
              <label class="radio-option">
                <input type="radio" name="sexe" value="femme" />
                <span>Femme</span>
              </label>
            </div>
          </div>

        </div>

        <button type="submit" class="btn-submit">
          <i class="fas fa-user-plus"></i> Créer mon compte
        </button>
      </form>

      <div class="links">
        <span>Inscription participant ? <a href="index.php?action=inscription_participants">S'inscrire ici</a></span>
        <span>Déjà inscrit ? <a href="index.php?action=login">Se connecter</a></span>
      </div>
    </div>
  </div>

<script>
function verifierFormulaire() {
  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;
  const confirmPassword = document.getElementById("confirmPassword").value;
  const emailError = document.getElementById("emailError");
  const passwordError = document.getElementById("passwordError");
  const confirmError = document.getElementById("confirmError");

  emailError.textContent = "";
  passwordError.textContent = "";
  confirmError.textContent = "";

  const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  let valid = true;

  if (!regexEmail.test(email)) {
    emailError.textContent = "Adresse email invalide";
    valid = false;
  }
  if (password.length < 6) {
    passwordError.textContent = "Minimum 6 caractères requis";
    valid = false;
  }
  if (password !== confirmPassword) {
    confirmError.textContent = "Les mots de passe ne correspondent pas";
    valid = false;
  }
  return valid;
}

function togglePass(inputId, iconId) {
  const input = document.getElementById(inputId);
  const icon = document.getElementById(iconId);
  if (input.type === "password") {
    input.type = "text";
    icon.className = "fas fa-eye-slash";
  } else {
    input.type = "password";
    icon.className = "fas fa-eye";
  }
}
</script>
</body>
</html>