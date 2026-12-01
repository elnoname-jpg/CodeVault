
<?php
require_once 'databaseconnect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$sauvegarde = null;

if ($id) {
    $stmt = $conn->prepare(
        "SELECT id, nom, description, contenu
         FROM extraits
         WHERE id = :id"
    );
    $stmt->execute([':id' => $id]);
    $sauvegarde = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$sauvegarde) {
        http_response_code(404);
        exit("Sauvegarde introuvable.");
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $sauvegarde ? "Modifier une sauvegarde" : "Créer une sauvegarde" ?></title>
<link rel="stylesheet" href="./assets/css/style.css">
<link rel="stylesheet" href="assets/dsfr/utility/utility.min.css">
<link rel="stylesheet" href="assets/dsfr/dsfr.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono&display=swap');

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    overflow: hidden;
    font-family: Marianne, Arial, sans-serif;
    color: var(--text-default-grey, #161616);
    background: var(--background-default-grey, #fff);
}

.sauvegarde,
.back {
    position: fixed;
    top: 1vh;
    z-index: 10;
}

.sauvegarde {
    right: 1vw;
}

.back {
    left: 1vw;
}

.Copier:hover {
    background: var(--background-action-high-blue-france-hover, #000091);
    border-color: var(--border-action-high-blue-france, #000091);
    box-shadow: 0 0 0 2px var(--border-action-high-blue-france, #000091);
}

.ZoneDeText {
    position: absolute;
    top: 7vh;
    left: 1vw;
    width: calc(100vw - 25vw);
    height: 85vh;
    background: #080D18;
    border: 1px solid #263247;
    border-radius: 0;
    overflow: hidden;
}

#editor {
    width: 100%;
    height: 100%;
}

/* Panneau d'informations : style sobre inspiré des composants DSFR */
.Info {
    position: absolute;
    top: 12vh;
    right: 1vw;
    width: clamp(220px, 22vw, 340px);
    display: flex;
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
    padding: 1.5rem;
    background: var(--background-alt-grey, #f6f6f6);
    border: 1px solid var(--border-default-grey, #6a6a6a);
    border-radius: 0;
    box-shadow: none;
}

.Nom,
.Description {
    display: block;
    width: 100%;
    border: 1px solid var(--border-plain-grey, #929292);
    border-bottom: 2px solid var(--border-plain-grey, #929292);
    border-radius: 0;
    background: var(--background-contrast-grey, #eeeeee);
    color: var(--text-default-grey, #161616);
    font: inherit;
    padding: 0.75rem 1rem;
    transition: border-color 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
}

.Nom {
    min-height: 3.5rem;
    text-align: left;
}

.Description {
    min-height: 10rem;
    resize: vertical;
    line-height: 1.5;
}

.Nom::placeholder,
.Description::placeholder {
    color: var(--text-mention-grey, #666666);
    opacity: 1;
}

.Nom:focus,
.Description:focus {
    outline: 2px solid var(--border-action-high-blue-france, #000091);
    outline-offset: 2px;
    border-color: var(--border-action-high-blue-france, #000091);
    border-bottom-color: var(--border-action-high-blue-france, #000091);
    box-shadow: none;
}

.Nom:hover,
.Description:hover {
    border-color: var(--border-plain-grey, #6a6a6a);
}

.Copier {
    position: absolute;
    left: 1vw;
    top: 94vh;
    width: calc(75vw - 2vw);
    height: 5vh;
    text-align: center !important;
    display: flex;
    justify-content: center;
    align-items: center;
}

@media (max-width: 700px) {
    body {
        overflow: auto;
    }

    .ZoneDeText {
        width: 98vw;
        height: 58vh;
        top: 7vh;
    }

    .Info {
        top: 68vh;
        left: 1vw;
        right: 1vw;
        width: auto;
        padding: 1rem;
    }

    .Copier {
        top: 61vh;
        width: 98vw;
        height: 5vh;
    }
}
</style>

</head>

<body>

<button class="Copier fr-btn">Copier</button>

<button class="fr-btn sauvegarde" type="button"><?= $sauvegarde ? "Modifier" : "Sauvegarder" ?></button>

<button class="fr-btn fr-btn--secondary back" type="button">
    Retour
</button>

<div class="ZoneDeText">
    <div id="editor"></div>
</div>

<div class="Info">

    <textarea
        class="Nom fr-input"
        placeholder="Nom"
    ><?= htmlspecialchars($sauvegarde['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></textsssarea>

    <textarea
        class="Description fr-input"
        placeholder="Description"
        wrap="off"
    ><?= htmlspecialchars($sauvegarde['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textsssarea>

</div>


<script src="./package/min/vs/loader.js"></script>

<script>

const Retour = document.querySelector(".back");
const Copier = document.querySelector(".Copier");
const Sauvegarde = document.querySelector(".Sauvegarde");

let editor = null;

const SauvegardeExistante = <?= json_encode(
    $sauvegarde,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;


// RETOUR

Retour.addEventListener("click", () => {

    window.location.href = "index.php";

});


// MONACO

require.config({
    paths: {
        vs: './package/min/vs'
    }
});

require(['vs/editor/editor.main'], function () {

    monaco.editor.defineTheme('MonTheme', {

        base: 'vs-dark',
        inherit: true,

        rules: [],

        colors: {

            'editor.background': '#080D18',
            'editor.foreground': '#E2E8F0',

            'editorLineNumber.foreground': '#64748B',
            'editorLineNumber.activeForeground': '#60A5FA',

            'editorCursor.foreground': '#60A5FA',

            'editor.selectionBackground': '#264F78',

            'editor.lineHighlightBackground': '#172033',

            'editorIndentGuide.background1': '#263247',
            'editorIndentGuide.activeBackground1': '#3B82F6'

        }

    });

    editor = monaco.editor.create(
        document.getElementById('editor'),
        {

            value: SauvegardeExistante ? SauvegardeExistante.contenu : '',

            language: 'javascript',
            theme: 'MonTheme',

            automaticLayout: true,

            fontFamily: 'JetBrains Mono, monospace',

            fontSize: 14,
            lineHeight: 22,

            minimap: {
                enabled: true
            },

            lineNumbers: 'on',

            roundedSelection: true,
            scrollBeyondLastLine: false,

            tabSize: 4,
            insertSpaces: true,

            wordWrap: 'off',

            cursorBlinking: 'smooth',
            cursorSmoothCaretAnimation: 'on',

            smoothScrolling: true,
            renderWhitespace: 'selection',

            scrollbar: {
                verticalScrollbarSize: 8,
                horizontalScrollbarSize: 8
            }

        }
    );

    monaco.languages.typescript.javascriptDefaults
    .setDiagnosticsOptions({

        noSemanticValidation: true,
        noSyntaxValidation: true

    });

});


// COPIER

Copier.addEventListener("click", async () => {

    if (!editor) return;

    try {

        await navigator.clipboard.writeText(editor.getValue());

        Copier.textContent = "Copié";

        setTimeout(() => {
            Copier.textContent = "Copier";
        }, 500);

    } catch (error) {

        console.error(error);

        alert("Impossible de copier le script.");

    }

});



// SAUVEGARDER

Sauvegarde.addEventListener("click", async () => {

    if (!editor) {
        alert("L'éditeur n'est pas encore chargé.");
        return;
    }

    const nom = document.querySelector(".Nom").value.trim();

    const description =
        document.querySelector(".Description").value.trim();

    const contenu = editor.getValue();

    if (!nom) {
        alert("Donne un nom à ta sauvegarde !");
        return;
    }

    if (!contenu.trim()) {
        alert("Ton éditeur est vide !");
        return;
    }

    Sauvegarde.disabled = true;
    Sauvegarde.textContent = "Enregistrement...";

    try {

        const reponse = await fetch("enregistrer_sauvegarde.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                nom: nom,
                description: description,
                contenu: contenu
            })

        });

        const resultat = await reponse.json();

        if (!reponse.ok || !resultat.success) {
            throw new Error(
                resultat.message || "Erreur de sauvegarde"
            );
        }

        alert(SauvegardeExistante
            ? "Sauvegarde modifiée !"
            : "Sauvegarde enregistrée !");

        window.location.href = "index.php";

    } catch (error) {

        console.error(error);

        alert("Impossible d'enregistrer : " + error.message);

    } finally {

        Sauvegarde.disabled = false;
        Sauvegarde.textContent = SauvegardeExistante
        ? "Modifier"
        : "Sauvegarder";

    }

});


</script>

</body>
</html>
