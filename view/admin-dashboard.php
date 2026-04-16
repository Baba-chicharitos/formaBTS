<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Formations</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/ressources/dashboard.css">
</head>

<body class="dashboardBody">
    <div id="pageContent">
    <div class="dashboardWrapper">
        <header class="navbar">
            <div class="navbarLeft">
                <span class="navbarLogo">Espace Administrateur</span>
            </div>
            <nav class="navbarRight">
                <a href="index.php?action=admin_dashboard" class="navLink navLinkActive">Catalogue</a>
                <a href="index.php?action=logout" class="navLink">Se déconnecter</a>
            </nav>
        </header>

        <main class="dashboardMain">
            <aside class="sidebar">
                <div class="sidebarInner">
                    <p class="sidebarGreeting">
                        Bonjour,<br>
                        <span class="sidebarUserName">
                            <?php echo htmlspecialchars($userFirstName, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </p>
                </div>
            </aside>

            <section class="contentArea">
                <div class="contentCard">
                    <header class="contentHeader">
                        <h1 class="contentTitle">Administration du catalogue</h1>
                        <p class="contentSubtitle">
                            Gérez les formations et les inscriptions pour l'année <?php echo date('Y'); ?>.
                        </p>
                        <div style="margin-top: 1rem;">
                            <a href="index.php?action=create_formation" class="primaryButton" style="text-decoration: none;">Nouvelle Formation</a>
                        </div>
                    </header>

                    <?php if (!empty($errorMessage)) : ?>
                        <div class="alertMessage alertError">
                            <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($listeFormations)) : ?>
                        <p class="noDataMessage">Aucune formation trouvée.</p>
                    <?php else : ?>
                        <div class="catalogueGridContainer">
                            <div class="catalogueGrid">
                                <?php foreach ($listeFormations as $formationItem) : ?>
                                    <article class="formationCard">
                                        <div class="formationCardHeader">
                                            <h2 class="formationTitle">
                                                <?php echo htmlspecialchars($formationItem['libelleFormation']); ?>
                                            </h2>
                                            <?php if (!empty($formationItem['libelleDomaine'])) : ?>
                                                <span class="formationTag">
                                                    <?php echo htmlspecialchars($formationItem['libelleDomaine'], ENT_QUOTES, 'UTF-8'); ?>
                                                </span>
                                            <?php endif; ?>
                                            </div>

                                        <div class="formationCardBody">
                                           <ul class="formationMetaList">
                                                <li class="formationMetaItem">
                                                    <span class="metaLabel">Dates :</span> 
                                                    <?= date('d/m/Y', strtotime($formationItem['date_debut'])) ?> - <?= date('d/m/Y', strtotime($formationItem['date_fin'])) ?>
                                                </li>
                                                <li class="formationMetaItem">
                                                    <span class="metaLabel">Lieu :</span> 
                                                    <?= htmlspecialchars($formationItem['lieu'] ?? 'Non défini') ?>
                                                </li>
                                                <li class="formationMetaItem">
                                                    <span class="metaLabel">Inscrits :</span> 
                                                    <?= htmlspecialchars($formationItem['nb_places'] ?? '0') ?> places
                                                </li>
                                           </ul>
                                        </div>

                                        <footer class="formationCardFooter" style="flex-wrap: wrap; gap: 0.5rem;">
                                            <!-- Actions Admin -->
                                            <a href="index.php?action=edit_formation&id=<?= $formationItem['id_formation'] ?>" 
                                               class="secondaryButton" 
                                               style="text-decoration:none; text-align:center;">
                                                Modifier
                                            </a>
                                            
                                            <button class="primaryButton" 
                                                    style="background-color: #ef4444; border-color: #ef4444;"
                                                    onclick="if(confirm('Supprimer cette formation ?')) location.href='index.php?action=delete_formation&id=<?= $formationItem['id_formation'] ?>'">
                                                Supprimer
                                            </button>

                                            <!-- Actions Standard: état selon inscription/admin quota -->
                                            <?php
                                                $formationId = (int) $formationItem['id_formation'];
                                                $isInscrit = isset($inscritsSet[$formationId]);
                                                $isQuotaFull = ($nbFormationsInscrites >= 3);
                                            ?>

                                            <?php if ($isInscrit) : ?>
                                                <button type="button" class="dangerButton desinscrireBtn" data-id="<?= $formationId ?>">
                                                    Se désinscrire
                                                </button>
                                            <?php else : ?>
                                                <?php if ($isQuotaFull) : ?>
                                                    <button type="button" class="disabledButton" disabled>Quota atteint</button>
                                                <?php else : ?>
                                                    <button type="button" class="primaryButton inscriptionBtn" data-id="<?= $formationId ?>" data-libelle="<?= htmlspecialchars($formationItem['libelleFormation'], ENT_QUOTES, 'UTF-8'); ?>">S'inscrire</button>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <button type="button" class="secondaryButton detailsBtn" data-id="<?= $formationItem['id_formation'] ?>">Détails</button>
                                        </footer>

                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>
    </div>

    <!-- MODALES (Identiques au Dashboard User) -->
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
        // --- LOGIQUE MODALE DETAILS ---
        document.querySelectorAll(".detailsBtn").forEach(button => {
            button.addEventListener("click", () => {
                const formationId = button.dataset.id;
                // On pointe vers le contrôleur existant
                fetch("index.php?action=api_get_formation&id=" + formationId)
                    .then(response => response.json())
                    .then(data => {
                        if (!data || data.error) {
                            alert("Erreur lors du chargement des informations.");
                            return;
                        }
                        document.getElementById("modalData").innerHTML = `
                            <h2 class="modalTitle">${data.libelle}</h2>
                            <div class="modalSection"><h3>Objectif</h3><p>${data.objectif}</p></div>
                            <div class="modalSection"><h3>Contenu</h3><p>${data.contenu}</p></div>
                            <div class="modalSection">
                                <h3>Informations pratiques</h3>
                                <ul>
                                    <li><strong>Date :</strong> ${data.date_debut} → ${data.date_fin}</li>
                                    <li><strong>Lieu :</strong> ${data.lieu}</li>
                                    <li><strong>Coût :</strong> ${data.Cout_Form} €</li>
                                    <li><strong>Intervenants max :</strong> ${data.Nb_Max_Interv}</li>
                                </ul>
                            </div>
                        `;
                        document.getElementById("detailsModal").classList.remove("hidden");
                        const pc = document.getElementById("pageContent"); if (pc) pc.classList.add("blurred");
                    });
            });
        });

        const modalCloseBtn = document.querySelector(".modalClose");
        if (modalCloseBtn) {
            modalCloseBtn.addEventListener("click", () => {
                document.getElementById("detailsModal").classList.add("hidden");
                const pc = document.getElementById("pageContent"); if (pc) pc.classList.remove("blurred");
            });
        }

        // --- LOGIQUE MODALE INSCRIPTION ---
        document.querySelectorAll(".inscriptionBtn").forEach(button => {
            button.addEventListener("click", () => {
                const formationId = button.dataset.id || "";
                const formationLibelle = button.dataset.libelle || "Formation";

                // Injection du formulaire
                document.getElementById("inscriptionData").innerHTML = `
                    <h2 class="modalTitle">Inscription - ${formationLibelle}</h2>
                    <p class="modalHint">Admin : Vous vous inscrivez en tant que stagiaire.</p>
                    <form id="inscriptionForm" class="inscriptionForm" autocomplete="off">
                        <input type="hidden" name="idFormation" value="${formationId}">
                        
                        <div class="formSection">
                            <h3>Coordonnées</h3>
                            <div class="formGrid2">
                                <div class="formField">
                                    <label>Nom Asso</label>
                                    <input id="nomAssociation" type="text" name="nomAssociation">
                                </div>
                                <div class="formField">
                                    <label>N° Icom</label>
                                    <input id="numeroIcom" type="text" name="numeroIcom">
                                </div>
                            </div>
                        </div>

                        <div class="formSection">
                            <h3>Stagiaire (Vous)</h3>
                            <div class="formGrid2">
                                <div class="formField">
                                    <label>Nom Prénom</label>
                                    <input id="stagiaireNomPrenom" type="text" name="stagiaireNomPrenom">
                                </div>
                                <div class="formField">
                                    <label>Email</label>
                                    <input id="stagiaireEmail" type="email" name="stagiaireEmail">
                                </div>
                                <div class="formField">
                                    <label>Ville</label>
                                    <input id="stagiaireVille" type="text" name="stagiaireVille">
                                </div>
                                <div class="formField">
                                    <label>Fonction</label>
                                    <input id="stagiaireFonction" type="text" name="stagiaireFonction">
                                </div>
                            </div>
                             <div class="formField">
                                <label>Statut</label>
                                <div class="radioRow">
                                    <label class="radioItem"><input type="radio" name="stagiaireStatut" value="salarie"><span>Salarié</span></label>
                                    <label class="radioItem"><input type="radio" name="stagiaireStatut" value="benevole"><span>Bénévole</span></label>
                                </div>
                            </div>
                        </div>

                        <div class="formActions">
                            <button type="button" class="secondaryButton cancelBtn">Annuler</button>
                            <button type="button" class="primaryButton submitBtn">Confirmer Inscription</button>
                        </div>
                    </form>
                `;

                document.getElementById("inscriptionModal").classList.remove("hidden");
                const pc = document.getElementById("pageContent"); if (pc) pc.classList.add("blurred");

                // Pré-remplissage
                fetch("index.php?action=api_get_prefill")
                    .then(r => r.json())
                    .then(prefill => {
                        if (!prefill || prefill.error) return;
                        
                        const setVal = (id, val) => { const el = document.getElementById(id); if(el) el.value = val || ""; };
                        
                        setVal("nomAssociation", prefill.nom_association);
                        setVal("numeroIcom", prefill.numUnicom);
                        setVal("stagiaireNomPrenom", (prefill.nom || "") + " " + (prefill.prenom || ""));
                        setVal("stagiaireEmail", prefill.email);
                        setVal("stagiaireVille", prefill.ville);
                        setVal("stagiaireFonction", prefill.Fonction);

                        if (prefill.statut) {
                            const s = prefill.statut.toLowerCase();
                            if (s.includes("salarie")) document.querySelector('input[value="salarie"]').checked = true;
                            if (s.includes("benevole")) document.querySelector('input[value="benevole"]').checked = true;
                        }
                    });

                // Boutons du formulaire
                const insCancel = document.querySelector("#inscriptionModal .cancelBtn");
                if (insCancel) {
                    insCancel.addEventListener("click", () => {
                        document.getElementById("inscriptionModal").classList.add("hidden");
                        const pc = document.getElementById("pageContent"); if (pc) pc.classList.remove("blurred");
                    });
                }

                const insSubmit = document.querySelector("#inscriptionModal .submitBtn");
                if (insSubmit) {
                    insSubmit.addEventListener("click", () => {
                        const formData = new FormData(document.getElementById("inscriptionForm"));
                        fetch("index.php?action=api_submit_inscription", { method: "POST", body: formData })
                            .then(r => r.json())
                            .then(res => {
                                if (res.ok) {
                                    alert("Inscription réussie !");
                                    document.getElementById("inscriptionModal").classList.add("hidden");
                                    const pc = document.getElementById("pageContent"); if (pc) pc.classList.remove("blurred");
                                } else {
                                    alert("Erreur : " + (res.error || "Inconnue"));
                                }
                            });
                    });
                }
            });
        });
        const insClose = document.querySelector(".inscriptionClose");
        if (insClose) {
            insClose.addEventListener("click", () => {
                document.getElementById("inscriptionModal").classList.add("hidden");
                const pc = document.getElementById("pageContent"); if (pc) pc.classList.remove("blurred");
            });
        }

        // Desinscription (admin)
        document.querySelectorAll(".desinscrireBtn").forEach(btn => {
            btn.addEventListener("click", () => {
                const formationId = btn.dataset.id;

                if (!confirm('Confirmer la désinscription ?')) return;

                const fd = new FormData();
                fd.append('idFormation', formationId);

                fetch("index.php?action=api_desinscrire", { method: 'POST', body: fd })
                    .then(r => r.json())
                    .then(res => {
                        if (!res.ok) {
                            alert('Erreur désinscription');
                            return;
                        }
                        window.location.reload();
                    })
                    .catch(() => alert('Erreur réseau'));
            });
        });

        // Fermeture au clic extérieur
        window.onclick = function(event) {
            if (event.target.id === "detailsModal") {
                document.getElementById("detailsModal").classList.add("hidden");
                const pc = document.getElementById("pageContent"); if (pc) pc.classList.remove("blurred");
            }
            if (event.target.id === "inscriptionModal") {
                document.getElementById("inscriptionModal").classList.add("hidden");
                const pc = document.getElementById("pageContent"); if (pc) pc.classList.remove("blurred");
            }
        }
    </script>
</body>
</html>