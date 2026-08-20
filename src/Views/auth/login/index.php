<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php Helpers::asset('auth.css'); ?>">

<title>Connexion - École Primaire Al Amal</title>

</head>
<body>

<div class="login-container">
  <div class="login-card">
    <!-- Header -->
    <div class="login-header">
      <div class="login-logo">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
          <path d="M6 12v5c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2v-5"/>
          <path d="M12 22v-3"/>
        </svg>
      </div>
      <h1 class="login-title">Connexion</h1>
      <p class="login-subtitle">Accédez à votre espace de gestion scolaire</p>
    </div>

    <?php if (!empty($error)): ?>
      <div style="background: #fee2e2; border: 1px solid #f87171; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; text-align: center;">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <!-- Form -->
    <form action="<?php Helpers::pathUrl("") ?>" method="POST">
      <div class="form-group">
        <label class="form-label">
          Adresse email
          <span class="required">*</span>
        </label>
        <div class="input-wrapper">
          <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
            <polyline points="22,6 12,13 2,6"/>
          </svg>
          <input name="login" type="email" class="form-input" placeholder="nom@exemple.com" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">
          Mot de passe
          <span class="required">*</span>
        </label>
        <div class="input-wrapper">
          <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
          <input id="passwordInput" name="password" type="password" class="form-input" placeholder="••••••••" required>
          <button type="button" class="password-toggle" title="Afficher le mot de passe" onclick="const p=document.getElementById('passwordInput'); p.type = p.type === 'password' ? 'text' : 'password';">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
      </div>

      <div class="checkbox-wrapper">
        <input type="checkbox" id="remember" class="checkbox-input">
        <label for="remember" class="checkbox-label">Se souvenir de moi</label>
        <a href="#" class="forgot-password">Mot de passe oublié ?</a>
      </div>

      <button type="submit" class="btn-login">
        Se connecter
      </button>

    </form>

    <!-- Divider -->
    <div class="divider">
      <span>ou continuer avec</span>
    </div>

    <!-- Help Section -->
    <div class="help-section">
      <p class="help-text">
        Vous n'avez pas encore de compte ?
        <a href="#" class="help-link">Contacter l'administration</a>
      </p>
      <p class="help-text">
        Besoin d'aide ?
        <a href="#" class="help-link">Support technique</a>
      </p>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="login-footer">
  <a href="#">Confidentialité</a> • 
  <a href="#">Conditions d'utilisation</a> • 
  <a href="#">Contact</a>
</footer>



</body>
</html>