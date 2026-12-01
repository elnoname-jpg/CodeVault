let allCards = [];
    const selectedColors = new Set();

    async function loadCards() {
      try {
        const response = await fetch("./assets/PHP/Portail Applicatif.php"); 
        if (!response.ok) throw new Error("Erreur de chargement du JSON");
        allCards = await response.json();

        renderCards(allCards);
        renderTagFilters(allCards);
      } catch (error) {
        console.error(error);
      }
    }

    function renderCards(cardsData) {
      const contenaire = document.getElementById("contenaire");
      contenaire.innerHTML = "";

      cardsData.forEach(item => {
        const card = document.createElement("div");
        card.className = "fr-card fr-enlarge-link";

        let tagsHtml = "";

        for (let i = 0; i < item.tags.length; i++) {
            const tag = item.tags[i];
            tagsHtml += `<li><p class="fr-tag tag-${tag.color}">${tag.label}</p></li>`;
          }


        card.innerHTML = `
          <div class="fr-card__body">
            <div class="fr-card__content">
              <h3 class="fr-card__title"><a href="${item.lien}">${item.titre}</a></h3>
              <p class="fr-card__desc">${item.desc}</p>
              <div class="fr-card__start">
                <ul class="fr-tags-group">
                  ${tagsHtml}
                </ul>
                <p class="fr-card__detail">${item.detail}</p>
              </div>
            </div>
          </div>
          <div class="fr-card__header">
            <div class="fr-card__img">
              <img class="fr-responsive-img" src="${item.image}" alt="${item.alt}">
            </div>
          </div>
        `;

        contenaire.appendChild(card);
      });
    }

    // ===== TAGS BOUTONS (DSFR) =====
    function renderTagFilters(cardsData) {
      const tagFilters = document.getElementById("tagFilters");
      tagFilters.innerHTML = "";

      const allColors = new Set();
      cardsData.forEach(card => {
        card.tags.forEach(tag => allColors.add(tag.color.toLowerCase()));
      });

      allColors.forEach(color => {
        const button = document.createElement("button");
        button.type = "button";
        button.className = `fr-tag tag-${color}`;
        button.textContent = color;
        button.dataset.color = color;

        button.addEventListener("click", () => {
          const isActive = selectedColors.has(color);

          if (isActive) {
            selectedColors.delete(color);
            button.classList.remove("is-active");
          } else {
            selectedColors.add(color);
            button.classList.add("is-active");
          }

          filterCards();
        });

        tagFilters.appendChild(button);
      });
    }

    // ===== FILTRAGE =====
    const recherche = document.getElementById("header-search-input");
    const emptyMessage = document.getElementById("emptyMessage");

    function filterCards() {
      const filtre = recherche.value.toLowerCase().trim();

      const filtered = allCards.filter(card => {
        const titre = card.titre.toLowerCase();
        const tags = card.tags.map(t => t.label.toLowerCase());
        const colors = card.tags.map(t => t.color.toLowerCase());

        const matchTexte = titre.includes(filtre) || tags.some(t => t.includes(filtre));
        const matchColor = selectedColors.size === 0
          ? true
          : colors.some(c => selectedColors.has(c));

        return matchTexte && matchColor;
      });

      renderCards(filtered);

      if (emptyMessage) {
        emptyMessage.style.display = filtered.length === 0 ? "block" : "none";
      }
    }

    recherche.addEventListener("input", filterCards);

    loadCards();