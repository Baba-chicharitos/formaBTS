<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Forma - Connexion</title>
  <link rel="stylesheet" href="view/ressources/main.css" />
</head>

<body class="auth-body">
  <main class="auth">
    <section class="auth-card">
      <header class="auth-card__header">
        <p class="auth-card__title">Page de connexion</p>
        <h1>Ravi de vous revoir</h1>
        <p class="auth-card__subtitle">
          Acc&eacute;dez &agrave; votre espace pour g&eacute;rer vos
          formations, demandes et validations.
        </p>
      </header>

      <form class="auth-form" action="index.php?action=login" method="POST">
        <label class="form-label">Nom d'utilisateur</label>
        <div class="input-wrapper">
          <input type="text" id="username" name="username" placeholder="nom.p" required />
        </div>

        <div class="form-label__row">
          <label class="form-label" for="password">Mot de passe</label>
        </div>
        <div class="input-wrapper">
          <input type="password" id="password" name="password" placeholder="Votre mot de passe" required />
        </div>

        <button type="submit">Se connecter</button>
      </form>

      <footer class="auth-card__footer">
        <span>Pas encore de compte ?</span>
        <a class="form-link" href="index.php?action=register_form">Faire une demande d'acc&egrave;s</a>
      </footer>
    </section>
  </main>
</body>

</html>