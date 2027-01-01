<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>La Réussite Agronomique — Connexion</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Grand+Hotel&family=Baloo+2:wght@600;700;800&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="bg-circles">
    <div class="bg-circle-1"></div>
    <div class="bg-circle-2"></div>
</div>

<div class="page-container">

  <a href="{{ url('/') }}" class="brand">
    <div class="badge">
      <img src="/logo-reussite.png" alt="Logo">
    </div>
    <h1>La Réussite</h1>
    <div class="sub">AGRONOMIQUE</div>
  </a>

  <div class="card">

    <div class="tabs">
      <a href="{{ url('connexion') }}" class="tab {{ ($activeTab ?? 'login') === 'login' ? 'active' : '' }}">Se connecter</a>
      <a href="{{ url('inscription') }}" class="tab {{ ($activeTab ?? 'login') === 'signup' ? 'active' : '' }}">S'inscrire</a>
    </div>

    @if($errors->any())
      <div style="background:#FEF2F2; color:#B91C1C; padding:12px; border-radius:8px; font-size:13px; text-align:center; margin-bottom:14px; border:1px solid #FCA5A5; font-weight:600;">
        @foreach($errors->all() as $e){{ $e }}<br>@endforeach
      </div>
    @endif

    <!-- LOGIN -->
    <form id="form-login" class="{{ ($activeTab ?? 'login') === 'login' ? 'active' : '' }}" method="POST" action="{{ route('login') }}">
      <div class="card-head">
        <h2 class="title">Bon retour parmi nous</h2>
        <p class="subtitle">Connectez-vous pour retrouver vos paniers bio.</p>
      </div>

      @csrf
      <?php if(session('success')): ?>
          <div style="background:#ECFDF5; color:#065F46; padding:12px; border-radius:8px; font-size:13px; text-align:center; margin-bottom:10px; border:1px solid #34D399; font-weight: bold;">
              <?php echo session('success'); ?>
          </div>
      <?php endif; ?>

      <?php if(request('compte') === 'client' && !session('erreur')): ?>
          <div style="background:#FEF2F2; color:#B91C1C; padding:12px; border-radius:8px; font-size:13px; text-align:center; margin-bottom:10px; border:1px solid #FCA5A5;">
              Connectez-vous avec un compte client pour commander.
          </div>
      <?php endif; ?>

      <?php if(session('erreur') || !empty($erreur)): ?>
          <div style="background:#FEF2F2; color:#B91C1C; padding:12px; border-radius:8px; font-size:13px; text-align:center; margin-bottom:10px; border:1px solid #FCA5A5;">
              <?php echo htmlspecialchars(session('erreur') ?? $erreur, ENT_QUOTES, 'UTF-8'); ?>
          </div>
      <?php endif; ?>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
        <input type="email" name="email" required value="{{ old('email') }}" placeholder="votre@email.com">
      </div>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
        <input type="password" name="password" required placeholder="Mot de passe" id="pw-login">
        <div class="eye" onclick="togglePw('pw-login', this)">
            <i class="fas fa-eye"></i>
        </div>
      </div>

      <div class="row-between">
        <label class="remember"><input type="checkbox"> Se souvenir de moi</label>
        <a href="{{ route('password.request', 'client') }}">Mot de passe oublié ?</a>
      </div>

      <button type="submit" class="btn-primary">
        Se connecter
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </button>

      <div class="divider">ou</div>

      <button type="button" class="btn-google">
        <svg width="18" height="18" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.6 6.1 29.6 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.7-.4-3.5Z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.6 15.9 18.9 13 24 13c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.6 6.1 29.6 4 24 4 16.3 4 9.7 8.3 6.3 14.7Z"/><path fill="#4CAF50" d="M24 44c5.5 0 10.4-1.9 14.3-5.1l-6.6-5.4c-2 1.5-4.6 2.5-7.7 2.5-5.3 0-9.7-3.3-11.3-8H5.1V33C8.5 39.6 15.7 44 24 44Z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.3 4.2-4.2 5.5l6.6 5.4C41.4 35.6 44 30.2 44 24c0-1.3-.1-2.7-.4-3.5Z"/></svg>
        Continuer avec Google
      </button>

      <p class="switch-line">Pas encore de compte ? <a href="{{ url('inscription') }}">Créer un compte</a></p>
    </form>

    <!-- SIGNUP -->
    <form id="form-signup" class="{{ ($activeTab ?? 'login') === 'signup' ? 'active' : '' }}" method="POST" action="{{ route('register') }}">
      @csrf
      <div class="card-head">
        <h2 class="title">Créer un compte</h2>
        <p class="subtitle">Rejoignez La Réussite Agronomique.</p>
      </div>

      <?php if(!empty($erreur)): ?>
          <div style="background:#FEF2F2; color:#B91C1C; padding:12px; border-radius:8px; font-size:13px; text-align:center; margin-bottom:10px; border:1px solid #FCA5A5;">
              <?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?>
          </div>
      <?php endif; ?>

      <div class="row2">
        <div class="field">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
          <input type="text" name="prenom" required value=\"{{ old('prenom') }}\" placeholder="Prénom">
        </div>
        <div class="field">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
          <input type="text" name="nom" required value=\"{{ old('nom') }}\" placeholder="Nom">
        </div>
      </div>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
        <input type="email" name="email" required value="{{ old('email') }}" placeholder="votre@email.com">
      </div>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .3 2 .7 3a2 2 0 0 1-.4 2.1L8 10.1a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2-.5c1 .3 2 .5 3 .6a2 2 0 0 1 1.7 2Z"/></svg>
        <input type="tel" name="telephone" required value=\"{{ old('telephone') }}\" placeholder="Ex: 0167424373">
      </div>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
        <input type="password" name="password" required placeholder="Mot de passe" id="pw-signup">
        <div class="eye" onclick="togglePw('pw-signup', this)">
            <i class="fas fa-eye"></i>
        </div>
      </div>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><path d="m10.5 15.5 1.2 1.2 2.3-2.4"/></svg>
        <input type="password" name="password_confirmation" required placeholder="Confirmer le mot de passe" id="pw-signup-confirm">
        <div class="eye" onclick="togglePw('pw-signup-confirm', this)">
            <i class="fas fa-eye"></i>
        </div>
      </div>

      <p class="terms">En créant un compte, vous acceptez nos <a href="#">Conditions d'utilisation</a> et notre <a href="#">Politique de confidentialité</a>.</p>

      <button type="submit" class="btn-primary">
        S'inscrire
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </button>

      <div class="divider">ou</div>

      <button type="button" class="btn-google">
        <svg width="18" height="18" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.6 6.1 29.6 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.7-.4-3.5Z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.6 15.9 18.9 13 24 13c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.6 6.1 29.6 4 24 4 16.3 4 9.7 8.3 6.3 14.7Z"/><path fill="#4CAF50" d="M24 44c5.5 0 10.4-1.9 14.3-5.1l-6.6-5.4c-2 1.5-4.6 2.5-7.7 2.5-5.3 0-9.7-3.3-11.3-8H5.1V33C8.5 39.6 15.7 44 24 44Z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.3 4.2-4.2 5.5l6.6 5.4C41.4 35.6 44 30.2 44 24c0-1.3-.1-2.7-.4-3.5Z"/></svg>
        S'inscrire avec Google
      </button>

      <p class="switch-line">Déjà un compte ? <a href="{{ url('connexion') }}">Se connecter</a></p>
    </form>

  </div>

  <a href="{{ url('/') }}" class="hint"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>

</div>

<script>
function togglePw(id, el){
  const input = document.getElementById(id);
  const icon = el.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  }
}
</script>

</body>
</html>