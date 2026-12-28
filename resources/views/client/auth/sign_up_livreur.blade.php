<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>La Réussite Agronomique — Devenir Livreur</title>
<script src="/tailwind.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Grand+Hotel&family=Baloo+2:wght@600;700;800&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/all.min.css">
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
      <img src="{{ asset('logo-reussite.png') }}" alt="Logo">
    </div>
    <h1>La Réussite</h1>
    <div class="sub">DEVENIR LIVREUR</div>
  </a>

  <div class="card">
    <div class="card-head">
      <h2 class="title">Rejoindre l'équipe</h2>
      <p class="subtitle">Vos documents seront vérifiés avant validation de votre compte.</p>
    </div>

    @if($errors->any())
      <div style="background:#FEF2F2; color:#B91C1C; padding:12px; border-radius:8px; font-size:13px; text-align:center; margin-bottom:10px; border:1px solid #FCA5A5;">
        @foreach($errors->all() as $error)
          {{ $error }}<br>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('livreur.signup.submit') }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:14px;">
      @csrf

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
        <input type="text" name="name" required placeholder="Nom et Prénoms" value="{{ old('name') }}">
      </div>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
        <input type="email" name="email" required placeholder="votre@email.com" value="{{ old('email') }}">
      </div>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .3 2 .7 3a2 2 0 0 1-.4 2.1L8 10.1a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2-.5c1 .3 2 .5 3 .6a2 2 0 0 1 1.7 2Z"/></svg>
        <input type="tel" name="phone" required placeholder="Ex: 0167424373" value="{{ old('phone') }}">
      </div>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
        <input type="password" name="password" required placeholder="Mot de passe" id="pw-signup">
        <div class="eye" onclick="togglePw('pw-signup', this)"><i class="fas fa-eye"></i></div>
      </div>

      <div class="field">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><path d="m10.5 15.5 1.2 1.2 2.3-2.4"/></svg>
        <input type="password" name="password_confirmation" required placeholder="Confirmer le mot de passe" id="pw-signup-confirm">
        <div class="eye" onclick="togglePw('pw-signup-confirm', this)"><i class="fas fa-eye"></i></div>
      </div>

      @include('partials.image-upload', ['name' => 'photo_id', 'label' => "Pièce d'identité", 'required' => true, 'hint' => 'Photo nette, texte lisible.'])

      @include('partials.image-upload', ['name' => 'photo_selfie', 'label' => 'Selfie avec la pièce', 'required' => true, 'hint' => 'Visage et pièce visibles ensemble.'])

      <p class="terms">En vous inscrivant, vous acceptez que vos documents soient vérifiés par notre équipe avant validation de votre compte livreur.</p>

      <button type="submit" class="btn-primary">
        Envoyer ma candidature
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </button>
    </form>

    <p class="switch-line">Déjà livreur ? <a href="{{ route('livreur.login') }}">Se connecter</a></p>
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
