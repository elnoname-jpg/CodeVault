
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
}

.sauvegarde {
    position: fixed;
    top: 1vh;

   
}
.back{
position: fixed;
    top: 1vh;
}

.sauvegarde {
    right: 1vw;
}

.back {
    left: 1vw;
}


.Copier:hover {
    background: #3B82F6;
    border-color: #60A5FA;
    box-shadow: 0 0 10px 5px #60A5FA61;
}

.ZoneDeText {
    position: absolute;
    top: 7vh;
    left: 1vw;

    width: calc(100vw - 25vw);
    height: 85vh;

    background: #080D18;
    border: 1px solid #263247;
    border-radius: 8px;

    overflow: hidden;
}

#editor {
    width: 100%;
    height: 100%;
}

.Info {
    position: absolute;
    top: 12vh;
    right: 1vw;

    display: flex;
    flex-direction: column;
    gap: 2vh;
    align-items: center;

    border: 1px solid #cacaca;
    box-shadow:0 0 7px #0000004d;
    padding: 12px;
}

.Nom,
.Description {
    border: 1px solid #003caa;
    background: #ffffff;
    color: black;

    
   
    padding: 10px;
}

.Nom {
    width: 12vw;
    height: 6vh;
    text-align: center;
}

.Description {
    width: 16vw;
    height: 21vh;
    resize: vertical;
}



.Copier {
    position: absolute;
    left: 1vw;
    top: 94vh;

    width: calc(75vw - 0vw);
    height: 5vh;
    
    text-align:center !important;
    display: flex;
    justify-content:center;
    align-items:center;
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
const Sauvegarde = document.querySelector(".sauvegarde");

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
