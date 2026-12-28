<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>La Réussite — Mot de passe oublié</title>
<link href="https://fonts.googleapis.com/css2?family=Grand+Hotel&family=Baloo+2:wght@600;700;800&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
<div class="bg-circles"><div class="bg-circle-1"></div><div class="bg-circle-2"></div></div>
<div class="page-container">
  <a href="{{ url('/') }}" class="brand">
    <div class="badge"><img src="{{ asset('logo-reussite.png') }}" alt="Logo"></div>
    <h1>La Réussite</h1>
    <div class="sub">SOUSLa Réussite — Mot de passe oublié</div>
  </a>
  <div class="card">
    <div class="card-head"><h2 class="title">Mot de passe oublié ?</h2><p class="subtitle">Entrez l'email de votre compte {{ $label }}, nous vous envoyons un lien.</p></div>
    @if(session('success'))
      <div style="background:#ECFDF5; color:#065F46; padding:12px; border-radius:8px; font-size:13px; text-align:center; margin-bottom:10px; border:1px solid #34D399; font-weight:bold;">{{ session('success') }}</div>
    @endif
    @if(session('error') || session('erreur') || $errors->any())
      <div style="background:#FEF2F2; color:#B91C1C; padding:12px; border-radius:8px; font-size:13px; text-align:center; margin-bottom:10px; border:1px solid #FCA5A5;">
        {{ session('error') ?? session('erreur') }}@foreach($errors->all() as $e){{ $e }}<br>@endforeach
      </div>
    @endif
    <form method="POST" action="{{ route('password.email', $type) }}" style="display:flex; flex-direction:column; gap:14px;">
      @csrf
      <div class="field"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg><input type="email" name="email" required placeholder="votre@email.com" value="{{ old('email') }}"></div>
      <button type="submit" class="btn-primary">Envoyer le lien</button>
    </form>
    <p class="switch-line"><a href="{{ route($loginRoute) }}">Retour à la connexion</a></p>
  </div>
</div>
<script>
function togglePw(id, el){const i=document.getElementById(id);const ic=el.querySelector("i");if(i.type==="password"){i.type="text";ic.classList.replace("fa-eye","fa-eye-slash");}else{i.type="password";ic.classList.replace("fa-eye-slash","fa-eye");}}
</script>
</body>
</html>
