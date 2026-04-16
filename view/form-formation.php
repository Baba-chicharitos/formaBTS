<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= isset($formation) ? 'Modifier' : 'Créer' ?> une formation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/ressources/dashboard.css">
</head>
<body class="dashboardBody">
    <div class="dashboardWrapper">
        <header class="navbar">
            <div class="navbarLeft">
                <span class="navbarLogo">Administration</span>
            </div>
            <nav class="navbarRight">
                <a href="index.php?action=admin_dashboard" class="navLink">Retour au catalogue</a>
            </nav>
        </header>

        <main class="dashboardMain" style="justify-content:center; align-items:center;">
            <section class="contentArea">
                <div class="contentCard" style="max-width: 800px;">
                    <header class="contentHeader">
                        <h1 class="contentTitle"><?= isset($formation) ? 'Modifier la formation' : 'Nouvelle formation' ?></h1>
                    </header>

                    <?php if (isset($error)): ?>
                        <div class="alertMessage alertError"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" class="inscriptionForm">
                        
                        <div class="formSection">
                            <h3>Détails de la formation</h3>
                            <div class="formGrid2">
                                <div class="formField formFieldFull">
                                    <label>Libellé</label>
                                    <input type="text" name="libelle" required value="<?= htmlspecialchars($formation['libelle'] ?? '') ?>">
                                </div>
                                <div class="formField formFieldFull">
                                    <label>Objectif</label>
                                    <input type="text" name="objectif" required value="<?= htmlspecialchars($formation['objectif'] ?? '') ?>">
                                </div>
                                <div class="formField formFieldFull">
                                    <label>Contenu (Description)</label>
                                    <textarea name="contenu" rows="4" style="border:1px solid #ccc; border-radius:12px; padding:0.5rem;"><?= htmlspecialchars($formation['contenu'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="formSection">
                            <h3>Session & Logistique</h3>
                            <div class="formGrid2">
                                <div class="formField">
                                    <label>Date Début</label>
                                    <input type="date" name="date_debut" required value="<?= htmlspecialchars($formation['date_debut'] ?? '') ?>">
                                </div>
                                <div class="formField">
                                    <label>Date Fin</label>
                                    <input type="date" name="date_fin" required value="<?= htmlspecialchars($formation['date_fin'] ?? '') ?>">
                                </div>
                                <div class="formField">
                                    <label>Date Limite Inscription</label>
                                    <input type="date" name="date_limite_inscription" required value="<?= htmlspecialchars($formation['date_limite_inscription'] ?? '') ?>">
                                </div>
                                <div class="formField">
                                    <label>Lieu</label>
                                    <input type="text" name="lieu" required value="<?= htmlspecialchars($formation['lieu'] ?? '') ?>">
                                </div>
                                <div class="formField">
                                    <label>Horaire</label>
                                    <input type="text" name="horaire" placeholder="ex: 9h-17h" value="<?= htmlspecialchars($formation['horaire'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="formSection">
                            <h3>Places & Coût</h3>
                            <div class="formGrid3">
                                <div class="formField">
                                    <label>Coût (€)</label>
                                    <input type="number" step="0.01" name="Cout_Form" required value="<?= htmlspecialchars($formation['Cout_Form'] ?? '') ?>">
                                </div>
                                <div class="formField">
                                    <label>Nb Places Total</label>
                                    <input type="number" name="nb_places" required value="<?= htmlspecialchars($formation['nb_places'] ?? '') ?>">
                                </div>
                                <div class="formField">
                                    <label>Max Intervenants</label>
                                    <input type="number" name="Nb_Max_Interv" required value="<?= htmlspecialchars($formation['Nb_Max_Interv'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="formActions">
                            <a href="index.php?action=admin_dashboard" class="secondaryButton" style="text-decoration:none; text-align:center; display:flex; align-items:center; justify-content:center;">Annuler</a>
                            <button type="submit" class="primaryButton">Enregistrer</button>
                        </div>

                    </form>
                </div>
            </section>
        </main>
    </div>
</body>
</html>