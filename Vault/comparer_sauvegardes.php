
<?php

require_once 'databaseconnect.php';

$id1 = filter_input(INPUT_GET, 'id1', FILTER_VALIDATE_INT);
$id2 = filter_input(INPUT_GET, 'id2', FILTER_VALIDATE_INT);

$sauvegardeGauche = null;
$sauvegardeDroite = null;

if ($id1 && $id2 && $id1 !== $id2) {

    $sql = "SELECT id, nom, description, contenu, date_creation
            FROM extraits
            WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([':id' => $id1]);

    $sauvegardeGauche = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt->execute([':id' => $id2]);

    $sauvegardeDroite = $stmt->fetch(PDO::FETCH_ASSOC);

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Comparer les sauvegardes</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono&display=swap');

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #0B0F19;
    color: #E5E7EB;
    font-family: 'JetBrains Mono', monospace;
    overflow: hidden;
}

.Back {
    position: fixed;
    top: 1vh;
    left: 50%;
    transform: translateX(-50%);

    height: clamp(32px, 4vh, 45px);
    width: clamp(80px, 7vw, 120px);

    border: 1px solid #334155;
    border-radius: 8px;

    background: #172033;
    color: #E5E7EB;

    cursor: pointer;
    z-index: 10;
}

.Back:hover {
    background: #3B82F6;
    border-color: #60A5FA;
    box-shadow: 0 0 10px 5px #60A5FA61;
}

.premier,
.deuxieme {
    position: absolute;
    top: 0;

    display: flex;
    flex-direction: column;
    gap: 10px;

    width: 40vw;
    height: 99vh;
}

.premier {
    left: 1vw;
}

.deuxieme {
    right: 1vw;
}

.Info1,
.Info2 {
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex-shrink: 0;
}

.Info2 {
    text-align: end;
}

.Info1 p,
.Info2 p {
    margin: 0;
    padding: 8px;
}

label {
    color: #a2a2a2;
}

.Nom,
.Date,
.Description,
.Nom2,
.Date2,
.Description2 {
    border: 1px solid #334155;
    background: #172033;
    border-radius: 8px;

    min-height: 35px;
    width: 100%;

    overflow: auto;
    text-align: center;
    overflow-wrap: anywhere;
}

.Description,
.Description2 {
    height: 12vh;
}

.Description {
    text-align: start;
}

.Description2 {
    text-align: end;
}

.ZoneDeTexte,
.ZoneDeTexte2 {
    flex: 1;
    min-height: 0;
    width: 100%;

    background: #080D18;
    border: 1px solid #263247;
    border-radius: 8px;

    overflow: hidden;
}

#editorGauche,
#editorDroite {
    width: 100%;
    height: 100%;
}

.caractere-different {
    background: rgba(239, 68, 68, 0.45);
    border-bottom: 2px solid #EF4444;
}

.copier,
.copier2 {
    flex-shrink: 0;

    height: 40px;
    width: 100%;

    border: 1px solid #334155;
    border-radius: 8px;

    background: #172033;
    color: #E5E7EB;

    cursor: pointer;
}

.copier:hover,
.copier2:hover {
    background: #3B82F6;
    border-color: #60A5FA;
}

</style>

</head>

<body>

<button class="Back">Retour</button>


<!-- GAUCHE -->

<div class="premier">

    <div class="Info1">

        <label>NOM</label>
        <p class="Nom">Chargement...</p>

        <label>DATE</label>
        <p class="Date">Chargement...</p>

        <label>DESCRIPTION</label>
        <p class="Description">Chargement...</p>

    </div>

    <div class="ZoneDeTexte">
        <div id="editorGauche"></div>
    </div>

    <button class="copier">Copier</button>

</div>


<!-- DROITE -->

<div class="deuxieme">

    <div class="Info2">

        <label>NOM</label>
        <p class="Nom2">Chargement...</p>

        <label>DATE</label>
        <p class="Date2">Chargement...</p>

        <label>DESCRIPTION</label>
        <p class="Description2">Chargement...</p>

    </div>

    <div class="ZoneDeTexte2">
        <div id="editorDroite"></div>
    </div>

    <button class="copier2">Copier</button>

</div>


<script src="./package/min/vs/loader.js"></script>

<script>

// =================================
// VARIABLES
// =================================

let editorGauche = null;
let editorDroite = null;

let decorationsGauche = [];
let decorationsDroite = [];

let timerComparaison = null;

const Retour = document.querySelector(".Back");

const CopierGauche = document.querySelector(".copier");
const CopierDroite = document.querySelector(".copier2");


// =================================
// RETOUR
// =================================

Retour.addEventListener("click", () => {

    window.location.href = "index.php";

});


// =================================
// CHARGER UNE SAUVEGARDE
// =================================


function ChargerSauvegarde(data, cote) {

    if (!data) {
        throw new Error("Une sauvegarde est introuvable.");
    }

    if (cote === "gauche") {

        document.querySelector(".Nom").textContent =
            data.nom;

        document.querySelector(".Date").textContent =
            data.date_creation;

        document.querySelector(".Description").textContent =
            data.description || "";

        editorGauche.setValue(data.contenu || "");

    } else {

        document.querySelector(".Nom2").textContent =
            data.nom;

        document.querySelector(".Date2").textContent =
            data.date_creation;

        document.querySelector(".Description2").textContent =
            data.description || "";

        editorDroite.setValue(data.contenu || "");

    }

}



// =================================
// COMPARAISON
// =================================

function Comparer() {

    const TexteGauche = editorGauche.getValue();
    const TexteDroite = editorDroite.getValue();

    const LignesGauche = TexteGauche.split("\n");
    const LignesDroite = TexteDroite.split("\n");

    const DecorationsGauche = [];
    const DecorationsDroite = [];

    const NombreLignes = Math.max(
        LignesGauche.length,
        LignesDroite.length
    );

    for (let i = 0; i < NombreLignes; i++) {

        const LigneGauche = LignesGauche[i] ?? "";
        const LigneDroite = LignesDroite[i] ?? "";

        let IndexGauche = 0;
        let IndexDroite = 0;

        while (
            IndexGauche < LigneGauche.length ||
            IndexDroite < LigneDroite.length
        ) {

            // IGNORER LES ESPACES

            while (
                IndexGauche < LigneGauche.length &&
                /\s/.test(LigneGauche[IndexGauche])
            ) {
                IndexGauche++;
            }

            while (
                IndexDroite < LigneDroite.length &&
                /\s/.test(LigneDroite[IndexDroite])
            ) {
                IndexDroite++;
            }

            if (
                IndexGauche >= LigneGauche.length &&
                IndexDroite >= LigneDroite.length
            ) {
                break;
            }

            const CaractereGauche =
                LigneGauche[IndexGauche];

            const CaractereDroite =
                LigneDroite[IndexDroite];


            // CARACTERES DIFFERENTS

            if (CaractereGauche !== CaractereDroite) {

                if (CaractereGauche !== undefined) {

                    DecorationsGauche.push({

                        range: new monaco.Range(
                            i + 1,
                            IndexGauche + 1,
                            i + 1,
                            IndexGauche + 2
                        ),

                        options: {
                            inlineClassName: "caractere-different"
                        }

                    });

                }

                if (CaractereDroite !== undefined) {

                    DecorationsDroite.push({

                        range: new monaco.Range(
                            i + 1,
                            IndexDroite + 1,
                            i + 1,
                            IndexDroite + 2
                        ),

                        options: {
                            inlineClassName: "caractere-different"
                        }

                    });

                }

            }

            if (CaractereGauche !== undefined) {
                IndexGauche++;
            }

            if (CaractereDroite !== undefined) {
                IndexDroite++;
            }

        }

    }


    // APPLICATION DES DECORATIONS

    decorationsGauche = editorGauche.deltaDecorations(
        decorationsGauche,
        DecorationsGauche
    );

    decorationsDroite = editorDroite.deltaDecorations(
        decorationsDroite,
        DecorationsDroite
    );

}


// =================================
// COMPARAISON EN DIRECT
// =================================

function ComparaisonLive() {

    clearTimeout(timerComparaison);

    timerComparaison = setTimeout(() => {

        Comparer();

    }, 100);

}


// =================================
// COPIER
// =================================

async function CopierTexte(editor, bouton) {

    if (!editor) return;

    try {

        await navigator.clipboard.writeText(
            editor.getValue()
        );

        bouton.textContent = "Copié";

        setTimeout(() => {

            bouton.textContent = "Copier";

        }, 500);

    } catch (error) {

        console.error(error);

        alert("Impossible de copier le script.");

    }

}

CopierGauche.addEventListener("click", () => {

    CopierTexte(editorGauche, CopierGauche);

});

CopierDroite.addEventListener("click", () => {

    CopierTexte(editorDroite, CopierDroite);

});


// =================================
// INITIALISATION MONACO
// =================================

require.config({

    paths: {
        vs: "./package/min/vs"
    }

});


require(["vs/editor/editor.main"], async function () {

    try {

        // THEME

        monaco.editor.defineTheme("MonTheme", {

            base: "vs-dark",
            inherit: true,

            rules: [],

            colors: {

                "editor.background": "#080D18",
                "editor.foreground": "#E2E8F0",

                "editorLineNumber.foreground": "#64748B",
                "editorLineNumber.activeForeground": "#60A5FA",

                "editorCursor.foreground": "#60A5FA",

                "editor.selectionBackground": "#264F78",

                "editor.lineHighlightBackground": "#172033",

                "editorIndentGuide.background1": "#263247",
                "editorIndentGuide.activeBackground1": "#3B82F6"

            }

        });


        // OPTIONS

        const OptionsEditeur = {

            value: "",

            language: "javascript",
            theme: "MonTheme",

            automaticLayout: true,

            fontFamily: "JetBrains Mono, monospace",

            fontSize: 14,
            lineHeight: 22,

            minimap: {
                enabled: true
            },

            lineNumbers: "on",

            roundedSelection: true,
            scrollBeyondLastLine: false,

            tabSize: 4,
            insertSpaces: true,

            wordWrap: "off",

            cursorBlinking: "smooth",
            cursorSmoothCaretAnimation: "on",

            smoothScrolling: true,
            renderWhitespace: "selection",

            scrollbar: {
                verticalScrollbarSize: 8,
                horizontalScrollbarSize: 8
            }

        };


        // CREATION DES DEUX EDITEURS

        editorGauche = monaco.editor.create(
            document.getElementById("editorGauche"),
            { ...OptionsEditeur }
        );

        editorDroite = monaco.editor.create(
            document.getElementById("editorDroite"),
            { ...OptionsEditeur }
        );


        // DIAGNOSTICS

        monaco.languages.typescript.javascriptDefaults
        .setDiagnosticsOptions({

            noSemanticValidation: true,
            noSyntaxValidation: true

        });


        // COMPARAISON LIVE

        editorGauche.onDidChangeModelContent(ComparaisonLive);

        editorDroite.onDidChangeModelContent(ComparaisonLive);


        // =================================
        // CHARGEMENT DES DEUX SAUVEGARDES
        // =================================

        
const SauvegardeGauche = <?= json_encode(
    $sauvegardeGauche,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const SauvegardeDroite = <?= json_encode(
    $sauvegardeDroite,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

if (!SauvegardeGauche || !SauvegardeDroite) {

    throw new Error(
        "Impossible de récupérer les deux sauvegardes."
    );

}

if (String(SauvegardeGauche.id) === String(SauvegardeDroite.id)) {

    throw new Error(
        "Tu dois sélectionner deux sauvegardes différentes."
    );

}

ChargerSauvegarde(SauvegardeGauche, "gauche");

ChargerSauvegarde(SauvegardeDroite, "droite");

Comparer();


    } catch (error) {

        console.error(error);

        alert(error.message || "Erreur lors du chargement.");

    }

});

</script>

</body>
</html>
