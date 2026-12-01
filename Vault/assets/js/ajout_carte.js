const contenaireJSON = document.getElementById('contenaire');
const contenaireCarte = document.getElementById('contenaire2');

document.getElementById('voir').addEventListener('click', function (e) {
    e.preventDefault();
    const data = getFormData();
    contenaireJSON.innerHTML = `<pre>${JSON.stringify(data, null, 2)}</pre>`;
});

document.getElementById('voir_carte').addEventListener('click', function (e) {
    e.preventDefault();

    const data = getFormData();
    contenaireCarte.innerHTML = "";

    const card = document.createElement("div");
    card.className = "fr-card fr-enlarge-link";

    let tagsHtml = "";
    data.tags.forEach(tag => {
        tagsHtml += `
            <li>
                <p class="fr-tag tag-${tag.color}">${tag.label}</p>
            </li>
        `;
    });

    card.innerHTML = `
        <div class="fr-card__body">
            <div class="fr-card__content">
                <h3 class="fr-card__title">
                    <a href="${data.lien}">${data.titre}</a>
                </h3>
                <p class="fr-card__desc">${data.desc}</p>
                <div class="fr-card__start">
                    <ul class="fr-tags-group">
                        ${tagsHtml}
                    </ul>
                    <p class="fr-card__detail">${data.detail}</p>
                </div>
            </div>
        </div>
        <div class="fr-card__header">
            <div class="fr-card__img">
                <img class="fr-responsive-img" src="${data.image}" alt="${data.alt}">
            </div>
        </div>
    `;

    contenaireCarte.appendChild(card);
});


document.getElementById('hide_preview').addEventListener('click', function () {
    contenaireJSON.innerHTML = "";
    contenaireCarte.innerHTML = "";
});

function getFormData() {

    const labels = document.querySelectorAll('input[name="carte_label"]');
    const colors = document.querySelectorAll('input[name="carte_color"]');

    const tags = [];
document.querySelectorAll('input[name="carte_label"]').forEach((labelInput, i) => {
    const colorInput = document.querySelectorAll('input[name="carte_color"]')[i];
    if (labelInput.value && colorInput.value) {
        tags.push({ label: labelInput.value, color: colorInput.value });
    }
});


    return {
        titre: document.getElementById('carte_Titre').value,
        desc: document.getElementById('carte_description').value,
        lien: document.getElementById('carte_Url').value,
        detail: document.getElementById('carte_detail').value,
        image: document.getElementById('carte_image').value,
        alt: document.getElementById('carte_alt').value,
        tags: tags
    };
}


const ajouterTagBtn = document.getElementById('AjouterUnTag');
ajouterTagBtn.addEventListener('click', function (e) {
    e.preventDefault();

    const contenaireDeTags = document.querySelector('div[ContenaireDeTags]');

    const newLabelInput = document.createElement('input');
    newLabelInput.type = 'text';
    newLabelInput.name = 'carte_label';
    newLabelInput.placeholder = 'label de la carte';
    newLabelInput.required = true;
    newLabelInput.style.marginRight = "0.5rem";

    const newColorInput = document.createElement('input');
    newColorInput.type = 'text';
    newColorInput.name = 'carte_color';
    newColorInput.placeholder = 'couleur de la carte';
    newColorInput.required = true;
    newColorInput.style.marginRight = "1rem";

    contenaireDeTags.appendChild(newLabelInput);
    contenaireDeTags.appendChild(newColorInput);

});
const enleverTagBtn = document.getElementById('EnleverUnTag');
enleverTagBtn.addEventListener('click', function (e) {
    e.preventDefault();

    const contenaireDeTags = document.querySelector('div[ContenaireDeTags]');
    const labels = contenaireDeTags.querySelectorAll('input[name="carte_label"]');
    const colors = contenaireDeTags.querySelectorAll('input[name="carte_color"]');

    if (labels.length > 1 && colors.length > 1) {
        contenaireDeTags.removeChild(labels[labels.length - 1]);
        contenaireDeTags.removeChild(colors[colors.length - 1]);
    }
});
const ajouterCarteBtn = document.getElementById('Ajouter');
ajouterCarteBtn.addEventListener('click', function(e) {
    e.preventDefault(); // empêche le submit classique

    const data = getFormData(); // récupère toutes les valeurs + tags

    fetch('./ajout_carte.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(res => {
        if (res.success) {
            alert('Carte ajoutée !');
        } else {
            alert('Erreur : ' + res.message);
        }
    })
    .catch(err => {
        console.error('Erreur:', err);
        alert('Erreur réseau ou PHP');
    });
});