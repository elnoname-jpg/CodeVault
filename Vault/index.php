<?php
require_once 'databaseconnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['supprimer_sauvegardes'])) {

    $ids = $_POST['ids'] ?? [];

    // Vérifier que les IDs sont bien des nombres
    $ids = array_filter($ids, function ($id) {
        return filter_var($id, FILTER_VALIDATE_INT) !== false
            && (int)$id > 0;
    });

    $ids = array_unique(array_map('intval', $ids));

    if (!empty($ids)) {

        // Créer les ? selon le nombre de sauvegardes
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $sql = "DELETE FROM extraits WHERE id IN ($placeholders)";

        $stmt = $conn->prepare($sql);
        $stmt->execute(array_values($ids));

    }

    // Recharger la page après suppression
    header("Location: index.php");
    exit;
}



$sql = "SELECT id, nom, description, date_creation
        FROM extraits
        ORDER BY date_creation DESC";

$stmt = $conn->query($sql);
$sauvegardes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Gestion des sauvegardes</title>
<link rel="stylesheet" href="./assets/css/style.css">
<link rel="stylesheet" href="assets/dsfr/utility/utility.min.css">
<link rel="stylesheet" href="assets/dsfr/dsfr.min.css">

<style>

@import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono&display=swap');
:root{
    --hauteur-header: 140px;
}
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: white;
    color: #E5E7EB;
    font-family: 'JetBrains Mono', monospace;
    padding-top: 0;
}

.Edit {
    position: absolute;
    top: calc(var(--hauteur-header) - 10px);
    left: 1vw;

    display: flex;
    flex-direction: column;
    gap: 2vh;

    border: 1px solid #ffffff81;
    
    padding: clamp(10px, 1vw, 20px);

    background: transparent;
}


.btn-suprimer{
    height: clamp(40px, 6vh, 55px);
    width: clamp(180px, 20vw, 280px);

    border: 1px solid #ffffff;
    

    background: #950000;
    color: white;

    
    cursor: pointer;
    
}
.btn-suprimer:hover{
    background: #ff2121 !important;
}




.AllSauvegardes {
    position: absolute;
    top: calc(var(--hauteur-header));
    left: 35%;
    
    padding:20px;
    box-shadow:0 0 3px 0px #7a7a7ab8;
    
    

    width: 30%;
    max-height: 65vh;
    overflow-y: none;
    
}

.SauvegardeItem {
    display: flex;
    align-items: center;
    gap: 12px;

    padding: 12px;
    margin-bottom: 10px;

    background: #f2f2f2;
    border: 1px solid rgb(219, 219, 219);

    color:black;
}
.SauvegardeItem:hover {
  background: #e5e5e5;
}


.SauvegardeItem span {
    overflow-wrap: anywhere;
}

.DateSauvegarde {
    display: block;
    color: #000000;
    font-size: 10px;
    margin-top: 5px;
}

.DescriptionSauvegarde {
    display: block;
    color: #000000;
    font-size: 11px;
    margin-top: 6px;
}

.fr-search-bar {
    position: absolute;
    top: calc(var(--hauteur-header));
    right: 2vw;

    width: clamp(180px, 20vw, 280px);
    height: clamp(40px, 6vh, 55px);

}


h3{

}

</style>

</head>

<body>
<header role="banner" class="fr-header">
    <div class="fr-header__body">
        <div class="fr-container">
            <div class="fr-header__body-row">
                <div class="fr-header__brand fr-enlarge-link">
                    <div class="fr-header__brand-top">
                        <div class="fr-header__logo">
                            <p class="fr-logo">
                                Intitulé
                                <br>officiel
                            </p>
                        </div>
                    </div>
                    <div class="fr-header__service">
                        <a href="/" title="Accueil - [À MODIFIER - Nom du site / service] - Nom de l’entité (ministère, secrétariat d‘état, gouvernement)">
                            <p class="fr-header__service-title">
                                Nom du site / service
                            </p>
                        </a>
                        <p class="fr-header__service-tagline">baseline - précisions sur l‘organisation</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
    <button></button>
<div class="fr-search-bar" role="search">
    <label class="fr-label" for="search-input">
        Rechercher
    </label>
    <input class="fr-input" aria-describedby="search-input-messages" placeholder="Rechercher" id="search-input" type="search">
    <div class="fr-messages-group" id="search-input-messages" aria-live="polite">
    </div>
</div>

<div class="Edit">
    <button class="btn-suprimer" type="button">
        suprimer une sauvegarde
    </button>

    <button class="fr-btn" type="button" style="width: 100%;">
        Ajouter une sauvegarde
    </button>

    <button class="fr-btn fr-btn--secondary" type="button" style="width: 100%;">
    Comparer deux sauvegardes
</button>

</div>

<div class="AllSauvegardes">

    <h3>Mes sauvegardes</h3>

    <div id="ListeSauvegardes"></div>

</div>

<script>

// RÉCUPÉRATION DES DONNÉES PHP
const ToutesLesSauvegardes = <?= json_encode(
    $sauvegardes,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

// SÉLECTEURS
const Compare = document.querySelector(".fr-btn.fr-btn--secondary");

const btn_suprimer = document.querySelector(".btn-suprimer");

const ListeSauvegardes =
    document.querySelector("#ListeSauvegardes");

const Recherche =
    document.querySelector(".fr-input");


// AJOUTER UNE SAUVEGARDE

document.querySelector(".fr-btn")
.addEventListener("click", () => {

    window.location.href = "ajouter_sauvegarde.php";

});


// SUPPRIMER DES SAUVEGARDES

btn_suprimer.addEventListener("click", () => {

    const CasesCochees =
        ListeSauvegardes.querySelectorAll(
            'input[type="checkbox"]:checked'
        );

    if (CasesCochees.length === 0) {
        return;
    }

    const confirmation = confirm(
        `Supprimer ${CasesCochees.length} sauvegarde(s) ?`
    );

    if (!confirmation) return;

    // Créer un formulaire invisible
    const Formulaire = document.createElement("form");

    Formulaire.method = "POST";
    Formulaire.action = "index.php";

    // Action de suppression
    const Action = document.createElement("input");

    Action.type = "hidden";
    Action.name = "supprimer_sauvegardes";
    Action.value = "1";

    Formulaire.appendChild(Action);

    // Ajouter les IDs sélectionnés
    CasesCochees.forEach(Case => {

        const ID = document.createElement("input");

        ID.type = "hidden";
        ID.name = "ids[]";
        ID.value = Case.value;

        Formulaire.appendChild(ID);

    });

    document.body.appendChild(Formulaire);

    Formulaire.submit();

});


// AFFICHER LES SAUVEGARDES

function AfficherSauvegardes(Liste) {

    ListeSauvegardes.replaceChildren();

    if (Liste.length === 0) {

        ListeSauvegardes.textContent =
            "Aucune sauvegarde trouvée.";

        return;

    }

    Liste.forEach(sauvegarde => {

        // CRÉER LA LIGNE

        const Ligne = document.createElement("div");

        Ligne.className = "SauvegardeItem";
        Ligne.style.cursor = "pointer";
        Ligne.title = "Cliquer pour modifier cette sauvegarde";


        // CLIQUER SUR LA LIGNE POUR MODIFIER
        // SAUF SI ON CLIQUE SUR LA CHECKBOX OU SON LABEL

        Ligne.addEventListener("click", (event) => {

            if (event.target.closest(".fr-checkbox-group")) {
                event.stopPropagation();
                return;
            }

            if (event.target.closest("button")) {
                event.stopPropagation();
                return;
            }

            window.location.href =
                `ajouter_sauvegarde.php?id=${encodeURIComponent(sauvegarde.id)}`;

        });


        // GROUPE CHECKBOX DSFR

        const GroupeCheckbox = document.createElement("div");

        GroupeCheckbox.className = "fr-checkbox-group";


        // CHECKBOX

        const Checkbox = document.createElement("input");

        Checkbox.type = "checkbox";
        Checkbox.id = `checkbox-${sauvegarde.id}`;
        Checkbox.value = sauvegarde.id;


        // LABEL

        const Label = document.createElement("label");

        Label.className = "fr-label";
        Label.htmlFor = Checkbox.id;


        // TEXTE D'AIDE

        const TexteAide = document.createElement("span");

        TexteAide.className = "fr-hint-text";


        // MESSAGES DSFR

        const Messages = document.createElement("div");

        Messages.className = "fr-messages-group";
        Messages.id = `checkbox-messages-${sauvegarde.id}`;
        Messages.setAttribute("aria-live", "polite");

        Checkbox.setAttribute(
            "aria-describedby",
            Messages.id
        );


        // ASSEMBLER LA CHECKBOX

        Label.appendChild(TexteAide);

        GroupeCheckbox.append(
            Checkbox,
            Label,
            Messages
        );


        // INFORMATIONS DE LA SAUVEGARDE

        const Informations = document.createElement("div");

        Informations.style.flex = "1";


        // NOM

        const Nom = document.createElement("span");

        Nom.textContent = sauvegarde.nom;


        // DESCRIPTION

        const Description = document.createElement("small");

        Description.className = "DescriptionSauvegarde";

        Description.textContent =
            sauvegarde.description || "";


        // DATE

        const DateSauvegarde = document.createElement("small");

        DateSauvegarde.className = "DateSauvegarde";

        DateSauvegarde.textContent =
            sauvegarde.date_creation;


        // ASSEMBLER LES INFORMATIONS

        Informations.append(
            Nom,
            Description,
            DateSauvegarde
        );


        // ASSEMBLER LA LIGNE

        Ligne.append(
            GroupeCheckbox,
            Informations
        );


        // AJOUTER LA LIGNE À LA LISTE

        ListeSauvegardes.appendChild(Ligne);

    });

}


// RECHERCHE

Recherche.addEventListener("input", () => {

    const Texte = Recherche.value.toLowerCase();

    const Resultats = ToutesLesSauvegardes.filter(s =>

        s.nom.toLowerCase().includes(Texte) ||

        (s.description || "")
            .toLowerCase()
            .includes(Texte)

    );

    AfficherSauvegardes(Resultats);

});


// COMPARER DEUX SAUVEGARDES

Compare.addEventListener("click", () => {

    const CasesCochees =
        ListeSauvegardes.querySelectorAll(
            'input[type="checkbox"]:checked'
        );

    if (CasesCochees.length !== 2) {

        alert("Sélectionne exactement deux sauvegardes !");

        return;

    }

    const ID1 = CasesCochees[0].value;
    const ID2 = CasesCochees[1].value;

    if (ID1 === ID2) {

        alert("Sélectionne deux sauvegardes différentes.");

        return;

    }

    window.location.href =
        `comparer_sauvegardes.php?id1=${encodeURIComponent(ID1)}&id2=${encodeURIComponent(ID2)}`;

});


// INITIALISATION

AfficherSauvegardes(ToutesLesSauvegardes);

</script>

</body>
</html>
