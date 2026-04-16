<?php
// Vue pure : les variables suivantes doivent être fournies par le contrôleur :
// $view, $listeFormations, $listeHistorique, $nbFormationsInscrites, $inscritsSet, $userFirstName, $errorMessage

$view = $view ?? 'catalogue';
$nbFormationsInscrites = $nbFormationsInscrites ?? 0;
$inscritsSet = $inscritsSet ?? [];
$userFirstName = $userFirstName ?? 'Utilisateur';
$errorMessage = $errorMessage ?? null;
?>

<head>
    <meta charset="UTF-8">
    <title>Catalogue formations - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/ressources/dashboard.css">
</head>

<body class="dashboardBody">

    <div id="pageContent">


        <!-- Fond global et conteneur principal -->
        <div class="dashboardWrapper">

            <!-- Navbar supérieure -->
            <header class="navbar">
                <div class="navbarLeft">
                    <span class="navbarLogo">Catalogue formations</span>
                </div>
                <div class="navbarCounter">
                    <span class="counterValue">
                        <?php echo $nbFormationsInscrites; ?>/3
                    </span>
                </div>
                <nav class="navbarRight">
                    <a href="index.php?action=dashboard" class="navLink <?php echo ($view === 'catalogue') ? 'navLinkActive' : ''; ?>">Catalogue</a>
                    <a href="index.php?action=dashboard&view=historique" class="navLink <?php echo ($view === 'historique') ? 'navLinkActive' : ''; ?>">Historique</a>


                    <a href="index.php?action=logout" class="navLink">Déconnexion</a>
                </nav>
            </header>

            <!-- Contenu principal avec sidebar + catalogue -->
            <main class="dashboardMain">

                <!-- Sidebar -->
                <aside class="sidebar">
                    <div class="sidebarInner">
                        <p class="sidebarGreeting">
                            Bonjour,<br>
                            <span class="sidebarUserName">
                                <?php echo htmlspecialchars($userFirstName, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </p>
                        <!-- Espace pour du contenu futur -->
                    </div>
                </aside>

                <!-- Zone centrale -->
                <section class="contentArea">

                    <!-- Carte principale type "glass" pour respecter la DA -->
                    <div class="contentCard">

                        <!-- Zone message d'erreur si problème BDD -->
                        <?php if (!empty($errorMessage)) : ?>
                            <div class="alertMessage alertError">
                                <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($view === 'catalogue') : ?>

                            <header class="contentHeader">
                                <h1 class="contentTitle">Catalogue des formations</h1>
                                <p class="contentSubtitle">
                                    Consultez les formations disponibles pour l'année <?php echo date('Y'); ?>.
                                </p>
                            </header>

                            <?php if (empty($listeFormations)) : ?>
                                <p class="noDataMessage">
                                    Aucune formation disponible pour cette année.
                                </p>
                            <?php else : ?>
                                <div class="catalogueGridContainer">
                                    <div class="catalogueGrid">

                                        <?php foreach ($listeFormations as $formationItem) : ?>
                                            <article class="formationCard">
                                                <div class="formationCardHeader">
                                                    <h2 class="formationTitle">
                                                        <?php echo htmlspecialchars($formationItem['libelleFormation'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </h2>
                                                    <?php if (!empty($formationItem['libelleDomaine'])) : ?>
                                                        <span class="formationTag">
                                                            <?php echo htmlspecialchars($formationItem['libelleDomaine'], ENT_QUOTES, 'UTF-8'); ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="formationCardBody">
                                                    <?php if (!empty($formationItem['objectif'])) : ?>
                                                        <p class="formationObjective">
                                                            <?php echo htmlspecialchars($formationItem['objectif'], ENT_QUOTES, 'UTF-8'); ?>
                                                        </p>
                                                    <?php endif; ?>

                                                    <ul class="formationMetaList">
                                                        <?php if (!empty($formationItem['date_debut']) && !empty($formationItem['date_fin'])) : ?>
                                                            <li class="formationMetaItem">
                                                                <span class="metaLabel">Dates :</span>
                                                                <span class="metaValue">
                                                                    <?php
                                                                    $dateDebut = date('d/m/Y', strtotime($formationItem['date_debut']));
                                                                    $dateFin = date('d/m/Y', strtotime($formationItem['date_fin']));
                                                                    echo $dateDebut . ' - ' . $dateFin;
                                                                    ?>
                                                                </span>
                                                            </li>
                                                        <?php endif; ?>

                                                        <?php if (!empty($formationItem['lieu'])) : ?>
                                                            <li class="formationMetaItem">
                                                                <span class="metaLabel">Lieu :</span>
                                                                <span class="metaValue">
                                                                    <?php echo htmlspecialchars($formationItem['lieu'], ENT_QUOTES, 'UTF-8'); ?>
                                                                </span>
                                                            </li>
                                                        <?php endif; ?>

                                                        <?php if (!empty($formationItem['Cout_Form'])) : ?>
                                                            <li class="formationMetaItem">
                                                                <span class="metaLabel">Coût :</span>
                                                                <span class="metaValue">
                                                                    <?php echo htmlspecialchars($formationItem['Cout_Form'], ENT_QUOTES, 'UTF-8'); ?> €
                                                                </span>
                                                            </li>
                                                        <?php endif; ?>

                                                        <?php if (!empty($formationItem['Nb_Max_Interv'])) : ?>
                                                            <li class="formationMetaItem">
                                                                <span class="metaLabel">Intervenants max :</span>
                                                                <span class="metaValue">
                                                                    <?php echo htmlspecialchars($formationItem['Nb_Max_Interv'], ENT_QUOTES, 'UTF-8'); ?>
                                                                </span>
                                                            </li>
                                                        <?php endif; ?>

                                                        <?php if (!empty($formationItem['date_limite_inscription'])) : ?>
                                                            <li class="formationMetaItem">
                                                                <span class="metaLabel">Limite inscription :</span>
                                                                <span class="metaValue">
                                                                    <?php
                                                                    $dateLimite = date('d/m/Y', strtotime($formationItem['date_limite_inscription']));
                                                                    echo $dateLimite;
                                                                    ?>
                                                                </span>
                                                            </li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>


                                                <?php
                                                $formationId = (int) $formationItem['id_formation'];
                                                $isInscrit = isset($inscritsSet[$formationId]);
                                                $isQuotaFull = ($nbFormationsInscrites >= 3);
                                                ?>

                                                <footer class="formationCardFooter">

                                                    <?php if ($isInscrit) : ?>

                                                        <button
                                                            type="button"
                                                            class="dangerButton desinscrireBtn"
                                                            data-id="<?php echo $formationId; ?>">
                                                            Se désinscrire
                                                        </button>

                                                    <?php else : ?>

                                                        <?php if ($isQuotaFull) : ?>
                                                            <button
                                                                type="button"
                                                                class="disabledButton"
                                                                disabled>
                                                                Quota atteint
                                                            </button>
                                                        <?php else : ?>
                                                            <button
                                                                type="button"
                                                                class="primaryButton inscriptionBtn"
                                                                data-id="<?php echo $formationId; ?>"
                                                                data-libelle="<?php echo htmlspecialchars($formationItem['libelleFormation'], ENT_QUOTES, 'UTF-8'); ?>">
                                                                S'inscrire
                                                            </button>
                                                        <?php endif; ?>

                                                    <?php endif; ?>

                                                    <button
                                                        type="button"
                                                        class="secondaryButton detailsBtn"
                                                        data-id="<?php echo $formationId; ?>">
                                                        Détails
                                                    </button>

                                                </footer>

                                            </article>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                    </div>
        </div>
    <?php endif; ?>

<?php elseif ($view === 'historique') : ?>

    <header class="contentHeader">
        <h1 class="contentTitle">Historique des inscriptions</h1>
        <p class="contentSubtitle">
            Formations auxquelles vous êtes inscrit(e).
        </p>
    </header>

    <?php if (empty($listeHistorique)) : ?>
        <p class="noDataMessage">
            Vous n’êtes inscrit à aucune formation.
        </p>
    <?php else : ?>

        <div class="catalogueGridContainer">
            <div class="catalogueGrid">

                <?php foreach ($listeHistorique as $formationItem) : ?>
                    <article class="formationCard">

                        <div class="formationCardHeader">
                            <h2 class="formationTitle">
                                <?php echo htmlspecialchars($formationItem['libelleFormation']); ?>
                            </h2>

                            <?php if (!empty($formationItem['libelleDomaine'])) : ?>
                                <span class="formationTag">
                                    <?php echo htmlspecialchars($formationItem['libelleDomaine']); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="formationCardBody">
                            <p class="formationObjective">
                                <?php echo htmlspecialchars($formationItem['objectif']); ?>
                            </p>

                            <ul class="formationMetaList">
                                <li><strong>Dates :</strong>
                                    <?php
                                    echo date('d/m/Y', strtotime($formationItem['date_debut']))
                                        . ' - ' .
                                        date('d/m/Y', strtotime($formationItem['date_fin']));
                                    ?>
                                </li>

                                <li><strong>Lieu :</strong>
                                    <?php echo htmlspecialchars($formationItem['lieu']); ?>
                                </li>
                            </ul>
                        </div>

                        <footer class="formationCardFooter">
                            <button
                                type="button"
                                class="dangerButton desinscrireBtn"
                                data-id="<?php echo (int)$formationItem['id_formation']; ?>">
                                Se désinscrire
                            </button>

                            <button
                                type="button"
                                class="secondaryButton detailsBtn"
                                data-id="<?php echo (int)$formationItem['id_formation']; ?>">
                                Détails
                            </button>
                        </footer>

                    </article>
                <?php endforeach; ?>

            </div>
        </div>

    <?php endif; ?>



<?php endif; ?>




<!-- Conteneur scrollable des cartes de formations -->



    </div>
    </section>
    </main>
    </div>
    </div>
    <div id="detailsModal" class="modalOverlay hidden">
        <div class="modalContent">
            <button class="modalClose">&times;</button>
            <div id="modalData"></div>
        </div>
    </div>
    <div id="inscriptionModal" class="modalOverlay hidden">
        <div class="modalContent modalContentLarge">
            <button class="modalClose inscriptionClose">&times;</button>
            <div id="inscriptionData"></div>
        </div>
    </div>

    <script>
        document.querySelectorAll(".detailsBtn").forEach(button => {
            button.addEventListener("click", () => {
                const formationId = button.dataset.id;

                fetch("index.php?action=api_get_formation&id=" + formationId)
                    .then(response => response.json())
                    .then(data => {

                        if (!data || data.error) {
                            alert("Erreur lors du chargement des informations.");
                            return;
                        }

                        document.getElementById("modalData").innerHTML = `
                    <h2 class="modalTitle">${data.libelle}</h2>

                    <div class="modalSection">
                        <h3>Objectif</h3>
                        <p>${data.objectif}</p>
                    </div>

                    <div class="modalSection">
                        <h3>Contenu</h3>
                        <p>${data.contenu}</p>
                    </div>

                    <div class="modalSection">
                        <h3>Informations pratiques</h3>
                        <ul>
                            <li><strong>Date :</strong> ${data.date_debut} → ${data.date_fin}</li>
                            <li><strong>Lieu :</strong> ${data.lieu}</li>
                            <li><strong>Horaire :</strong> ${data.horaire}</li>
                            <li><strong>Places :</strong> ${data.nb_places}</li>
                            <li><strong>Coût :</strong> ${data.Cout_Form} €</li>
                            <li><strong>Date limite inscription :</strong> ${data.date_limite_inscription}</li>
                            <li><strong>Domaine :</strong> ${data.domaine}</li>
                            <li><strong>Association :</strong> ${data.nom_association}</li>
                            <li><strong>Intervenants max :</strong> ${data.Nb_Max_Interv}</li>
                        </ul>
                    </div>
                `;

                        document.getElementById("detailsModal").classList.remove("hidden");
                        document.getElementById("pageContent").classList.add("blurred");

                    });
            });
        });

        // Fermer modale
        document.querySelector(".modalClose").addEventListener("click", () => {
            document.getElementById("detailsModal").classList.add("hidden");
            document.getElementById("pageContent").classList.remove("blurred");

        });

        // Clic extérieur
        document.getElementById("detailsModal").addEventListener("click", event => {
            if (event.target.id === "detailsModal") {
                document.getElementById("detailsModal").classList.add("hidden");
                document.getElementById("pageContent").classList.remove("blurred");


            }
        });

        // --- INSCRIPTION (FORMULAIRE) ---
        document.querySelectorAll(".inscriptionBtn").forEach(button => {
            button.addEventListener("click", () => {
                const formationId = button.dataset.id || "";
                const formationLibelle = button.dataset.libelle || "Formation";

                // 1) Injecter le HTML d'abord (IMPORTANT)
                document.getElementById("inscriptionData").innerHTML = `
        <h2 class="modalTitle">Inscription - ${formationLibelle}</h2>

        <p class="modalHint">
          Numéro de formation sélectionnée : <strong>${formationId}</strong>
        </p>

        <form id="inscriptionForm" class="inscriptionForm" autocomplete="off">
          <input type="hidden" name="idFormation" value="${formationId}">
          <input type="hidden" name="libelleFormation" value="${formationLibelle}">

          <div class="formSection">
            <h3>Les coordonnées de votre association</h3>

            <div class="formGrid2">
              <div class="formField">
                <label>Nom de l'association</label>
                <input id="nomAssociation" type="text" name="nomAssociation">
              </div>

              <div class="formField">
                <label>N° Icom à Uniformation</label>
                <input id="numeroIcom" type="text" name="numeroIcom" placeholder="__/__/__/__/__/__/__/__">
              </div>
            </div>
          </div>

          <div class="formSection">
            <h3>L'interlocuteur de votre association</h3>

            <div class="formGrid2">
              <div class="formField">
                <label>Nom et Prénom</label>
                <input id="interlocuteurNomPrenom" type="text" name="interlocuteurNomPrenom">
              </div>

              <div class="formField">
                <label>Courriel</label>
                <input id="interlocuteurEmail" type="email" name="interlocuteurEmail">
              </div>

              <div class="formField">
                <label>Tèl.</label>
                <input id="interlocuteurTel" type="tel" name="interlocuteurTel">
              </div>

              <div class="formField">
                <label>Fax</label>
                <input id="interlocuteurFax" type="text" name="interlocuteurFax">
              </div>
            </div>
          </div>

          <div class="formSection">
            <h3>Le stagiaire</h3>

            <div class="formGrid2">
              <div class="formField">
                <label>Nom et Prénom</label>
                <input id="stagiaireNomPrenom" type="text" name="stagiaireNomPrenom">
              </div>

              <div class="formField">
                <label>Email</label>
                <input id="stagiaireEmail" type="email" name="stagiaireEmail">
              </div>

              <div class="formField formFieldFull">
                <label>Adresse</label>
                <input id="stagiaireAdresse" type="text" name="stagiaireAdresse" placeholder="Adresse complète">
              </div>

              <div class="formField">
                <label>Code Postal</label>
                <input id="stagiaireCp" type="text" name="stagiaireCp">
              </div>

              <div class="formField">
                <label>Ville</label>
                <input id="stagiaireVille" type="text" name="stagiaireVille">
              </div>
            </div>

            <div class="formField">
              <label>Statut</label>
              <div class="radioRow">
                <label class="radioItem">
                  <input type="radio" name="stagiaireStatut" value="salarie">
                  <span>Salarié</span>
                </label>
                <label class="radioItem">
                  <input type="radio" name="stagiaireStatut" value="benevole">
                  <span>Bénévole</span>
                </label>
              </div>
            </div>

            <div class="formField">
              <label>Fonction</label>
              <input id="stagiaireFonction" type="text" name="stagiaireFonction">
            </div>
          </div>

          <div class="formSection">
            <h3>Documents justificatifs</h3>
            <p class="modalHint">
              Documents justificatifs à joindre pour la vérification de la validité des informations fournies.
              La liste des formations proposées est disponible sur le site en ligne.
            </p>

            <div class="formField">
              <label>Pièces jointes</label>
              <input type="file" name="documents" multiple>
            </div>
          </div>

          <div class="formActions">
            <button type="button" class="secondaryButton cancelBtn">Annuler</button>
            <button type="button" class="primaryButton submitBtn">Envoyer la demande</button>
          </div>
        </form>
      `;

                // 2) Ouvrir la modale
                document.getElementById("inscriptionModal").classList.remove("hidden");
                document.getElementById("pageContent").classList.add("blurred");

                // 3) Prefill (APRES injection)
                fetch("index.php?action=api_get_prefill")
                    .then(r => r.json())
                    .then(prefill => {
                        if (!prefill || prefill.error) return;

                        const nomAssociation = document.getElementById("nomAssociation");
                        if (nomAssociation) nomAssociation.value = prefill.nom_association ?? "";

                        const numeroIcom = document.getElementById("numeroIcom");
                        if (numeroIcom) numeroIcom.value = prefill.numUnicom ?? "";

                        // Interlocuteur : tu as dit qu'on ne modifie pas en BDD,
                        // mais on peut laisser l'affichage pré-rempli.
                        const iEmail = document.getElementById("interlocuteurEmail");
                        if (iEmail) iEmail.value = prefill.interlocuteur_courriel ?? "";

                        const iTel = document.getElementById("interlocuteurTel");
                        if (iTel) iTel.value = prefill.interlocuteur_tel ?? "";

                        const iFax = document.getElementById("interlocuteurFax");
                        if (iFax) iFax.value = prefill.interlocuteur_fax ?? "";

                        const iNomPrenom = document.getElementById("interlocuteurNomPrenom");
                        if (iNomPrenom) iNomPrenom.value = `${prefill.nom ?? ""} ${prefill.prenom ?? ""}`.trim();

                        // Stagiaire
                        const sNomPrenom = document.getElementById("stagiaireNomPrenom");
                        if (sNomPrenom) sNomPrenom.value = `${prefill.nom ?? ""} ${prefill.prenom ?? ""}`.trim();

                        const sEmail = document.getElementById("stagiaireEmail");
                        if (sEmail) sEmail.value = prefill.email ?? "";

                        const sCp = document.getElementById("stagiaireCp");
                        if (sCp) sCp.value = prefill.CP ?? "";

                        const sVille = document.getElementById("stagiaireVille");
                        if (sVille) sVille.value = prefill.ville ?? "";

                        const sFonction = document.getElementById("stagiaireFonction");
                        if (sFonction) sFonction.value = prefill.Fonction ?? "";

                        const sAdresse = document.getElementById("stagiaireAdresse");
                        if (sAdresse) sAdresse.value = prefill.adresseComp ?? "";

                        // Statut radios
                        if (prefill.statut) {
                            const statut = String(prefill.statut).toLowerCase();
                            const radioS = document.querySelector('input[name="stagiaireStatut"][value="salarie"]');
                            const radioB = document.querySelector('input[name="stagiaireStatut"][value="benevole"]');
                            if (statut.includes("salarie") && radioS) radioS.checked = true;
                            if (statut.includes("benevole") && radioB) radioB.checked = true;
                        }
                    });

                // 4) Annuler
                document.querySelector("#inscriptionModal .cancelBtn").addEventListener("click", () => {
                    document.getElementById("inscriptionModal").classList.add("hidden");
                    document.getElementById("pageContent").classList.remove("blurred");
                });

                // 5) Submit au clic (PAS à l'ouverture)
                document.querySelector("#inscriptionModal .submitBtn").addEventListener("click", () => {
                    const form = document.getElementById("inscriptionForm");
                    const formData = new FormData(form);

                    fetch("index.php?action=api_submit_inscription", {
                            method: "POST",
                            body: formData
                        })
                        .then(r => r.json())
                        .then(res => {
                            if (!res.ok) {
                                alert("Erreur : " + (res.error || "envoi impossible"));
                                return;
                            }
                            alert("Informations enregistrées.");
                            document.getElementById("inscriptionModal").classList.add("hidden");
                            document.getElementById("pageContent").classList.remove("blurred");
                        })
                        .catch(() => alert("Erreur réseau / serveur"));
                });
            });
        });

        // Fermer modale inscription (croix)
        document.querySelector(".inscriptionClose").addEventListener("click", () => {
            document.getElementById("inscriptionModal").classList.add("hidden");
            document.getElementById("pageContent").classList.remove("blurred");
        });

        // Clic extérieur inscription
        document.getElementById("inscriptionModal").addEventListener("click", event => {
            if (event.target.id === "inscriptionModal") {
                document.getElementById("inscriptionModal").classList.add("hidden");
                document.getElementById("pageContent").classList.remove("blurred");
            }
        });

        document.querySelectorAll(".desinscrireBtn").forEach(btn => {
            btn.addEventListener("click", () => {
                const formationId = btn.dataset.id;

                const fd = new FormData();
                fd.append("idFormation", formationId);

                fetch("index.php?action=api_desinscrire", {
                        method: "POST",
                        body: fd
                    })
                    .then(r => r.json())
                    .then(res => {
                        if (!res.ok) {
                            alert("Erreur désinscription");
                            return;
                        }
                        // simple: on recharge pour mettre à jour les boutons
                        window.location.reload();
                    })
                    .catch(() => alert("Erreur réseau"));
            });
        });
    </script>

</body>

</html>