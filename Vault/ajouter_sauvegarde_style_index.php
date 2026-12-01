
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

:root {
    --couleur-principale: #6d4aff;
    --couleur-texte: #1f2937;
    --couleur-bordure: #e5e7eb;
    --couleur-fond: #ffffff;
    --couleur-fond-carte: #f8fafc;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    background: var(--couleur-fond);
    color: var(--couleur-texte);
    font-family: 'JetBrains Mono', monospace;
    overflow: hidden;
}

/* Boutons dans le même style que la page index */
.back,
.sauvegarde {
    position: fixed;
    top: 18px;
    z-index: 10;
    min-height: 44px;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: background .2s ease, box-shadow .2s ease, transform .2s ease;
}

.back {
    left: 20px;
}

.sauvegarde {
    right: 20px;
}

.back:hover,
.sauvegarde:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(109, 74, 255, .18);
}

.Copier {
    position: fixed;
    left: 1.5vw;
    bottom: 1.5vh;
    width: calc(75vw - 3vw);
    height: 48px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center !important;
    transition: background .2s ease, box-shadow .2s ease, transform .2s ease;
}

.Copier:hover {
    background: #3B82F6;
    border-color: #60A5FA;
    box-shadow: 0 0 12px rgba(96, 165, 250, .35);
    transform: translateY(-2px);
}

/* Éditeur Monaco */
.ZoneDeText {
    position: fixed;
    top: 82px;
    left: 1.5vw;
    width: calc(75vw - 3vw);
    height: calc(100vh - 150px);
    min-height: 240px;
    background: #080D18;
    border: 1px solid #d1d5db;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 28px rgba(15, 23, 42, .12);
}

#editor {
    width: 100%;
    height: 100%;
}

/* Panneau d'informations */
.Info {
    position: fixed;
    top: 82px;
    right: 1.5vw;
    width: calc(25vw - 3vw);
    min-width: 220px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    align-items: stretch;
    padding: 18px;
    background: var(--couleur-fond-carte);
    border: 1px solid var(--couleur-bordure);
    border-radius: 14px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, .07);
}

.Nom,
.Description {
    width: 100%;
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #111827;
    border-radius: 8px;
    font-family: inherit;
    font-size: 13px;
    padding: 12px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.Nom {
    min-height: 48px;
    text-align: center;
    resize: vertical;
}

.Description {
    height: 190px;
    resize: vertical;
}

.Nom::placeholder,
.Description::placeholder {
    color: #6b7280;
}

.Nom:focus,
.Description:focus {
    outline: none;
    border-color: var(--couleur-principale);
    box-shadow: 0 0 0 3px rgba(109, 74, 255, .12);
}

/* Adaptation aux écrans plus petits */
@media (max-width: 850px) {
    body {
        overflow: auto;
    }

    .ZoneDeText {
        position: absolute;
        top: 78px;
        left: 12px;
        width: calc(100vw - 24px);
        height: 58vh;
    }

    .Info {
        position: absolute;
        top: calc(78px + 58vh + 14px);
        left: 12px;
        right: 12px;
        width: auto;
        min-width: 0;
        flex-direction: row;
        align-items: flex-start;
    }

    .Nom {
        width: 35%;
    }

    .Description {
        flex: 1;
        height: 110px;
    }

    .Copier {
        position: absolute;
        left: 12px;
        bottom: 12px;
        width: calc(50% - 18px);
    }

    .sauvegarde {
        right: 12px;
    }

    .back {
        left: 12px;
    }
}

@media (max-width: 520px) {
    .Info {
        flex-direction: column;
    }

    .Nom,
    .Description {
        width: 100%;
    }

    .Description {
        height: 100px;
    }

    .ZoneDeText {
        height: 50vh;
    }

    .Info {
        top: calc(78px + 50vh + 14px);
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
        class="Nom"
        placeholder="Nom"
    ><?= htmlspecialchars($sauvegarde['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

    <textarea
        class="Description"
        placeholder="Description"
        wrap="off"
    ><?= htmlspecialchars($sauvegarde['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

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
