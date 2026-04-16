<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Forma - Demande de compte</title>
  <link rel="stylesheet" href="view/ressources/main.css" />
</head>

<body class="auth-body">
  <main class="auth">
    <section class="auth-card">
      <header class="auth-card__header">
        <p class="auth-card__title">Demande de cr&eacute;ation</p>
        <h1>Accédez aux formations</h1>
        <p class="auth-card__subtitle">
          Soumettez votre demande d'acc&egrave;s pour accéder aux formations .
        </p>
      </header>

      <form class="auth-form" action="index.php?action=register" method="POST">
        <label class="form-label" for="nom">Nom</label>
        <div class="input-wrapper">
          <input
            type="text"
            id="nom"
            name="nom"
            placeholder="Dupont"
            required />
        </div>

        <label class="form-label" for="prenom">Pr&eacute;nom</label>
        <div class="input-wrapper">
          <input
            type="text"
            id="prenom"
            name="prenom"
            placeholder="Jeanne"
            required />
        </div>

        <label class="form-label" for="postal">Code postal</label>
        <div class="input-wrapper">
          <input
            type="text"
            id="postal"
            name="postal"
            inputmode="numeric"
            maxlength="5"
            placeholder="75010"
            required />
        </div>

        <label class="form-label" for="ville">Ville</label>
        <div class="input-wrapper">
          <input
            type="text"
            id="ville"
            name="ville"
            placeholder="Paris"
            required />
        </div>

        <label class="form-label" for="email">Email</label>
        <div class="input-wrapper">
          <input
            type="email"
            id="email"
            name="email"
            placeholder="prenom.nom@forma.com"
            required />
        </div>

        <label class="form-label" for="role">Fonction</label>
        <div class="input-wrapper">
          <select id="role" name="role" required>
            <option value="" selected disabled>
              Choisissez votre statut
            </option>
            <option value="salarie">Salari&eacute;</option>
            <option value="benevole">B&eacute;n&eacute;vole</option>
          </select>
        </div>

        <div class="form-label__row">
          <label class="form-label" for="password">Mot de passe</label>
        </div>
        <div class="input-wrapper">
          <input type="password" id="password" name="password" placeholder="Votre mot de passe" required />
        </div>

        <button type="submit">Envoyer la demande</button>
      </form>

      <footer class="auth-card__footer">
        <span>Vous avez d&eacute;j&agrave; un compte ?</span>
        <a class="form-link" href="index.php?action=login_form">Retour &agrave; la connexion</a>
      </footer>
    </section>
  </main>
</body>

</html>