document.addEventListener("DOMContentLoaded", () => {
  const includeInput = document.querySelector("#include-input");
  const excludeInput = document.querySelector("#exclude-input");
  const cardsContainer = document.querySelector("#cards-container");

  includeInput.addEventListener("input", triggerSearch);
  excludeInput.addEventListener("input", triggerSearch);

  setupAutocomplete(includeInput);
  setupAutocomplete(excludeInput);

  function triggerSearch() {
    const include = includeInput.value.trim();
    const exclude = excludeInput.value.trim();

    fetch(
      `../backend/search_recipes.php?include=${encodeURIComponent(
        include
      )}&exclude=${encodeURIComponent(exclude)}`
    )
      .then((res) => res.json())
      .then((recipes) => {
        cardsContainer.innerHTML = "";
        if (recipes.length === 0) {
          cardsContainer.innerHTML = "<p>Aucune recette trouvée.</p>";
          return;
        }
        recipes.forEach((r) => cardsContainer.appendChild(createRecipeCard(r)));
      })
      .catch((err) => console.error("Error fetching recipes:", err));
  }

  function setupAutocomplete(input) {
    const dropdown = document.createElement("div");
    dropdown.className = "autocomplete";
    input.parentElement.appendChild(dropdown);

    input.addEventListener("input", () => {
      const q = input.value.trim();
      dropdown.innerHTML = "";
      if (q.length < 1) return;

      fetch(`../backend/autocomplete.php?q=${encodeURIComponent(q)}`)
        .then((res) => res.json())
        .then((items) => {
          items.forEach((item) => {
            const el = document.createElement("div");
            el.className = "autocomplete-item";
            el.textContent = item;
            el.addEventListener("click", () => {
              input.value = item;
              dropdown.innerHTML = "";
              triggerSearch();
            });
            dropdown.appendChild(el);
          });
        });
    });

    document.addEventListener("click", (e) => {
      if (!input.contains(e.target)) dropdown.innerHTML = "";
    });
  }

  // Reuse the same card creation logic as in sidemenu.js
  function createRecipeCard(recipe) {
    const div = document.createElement("div");
    div.className = "card";

    const imageName = generateImageName(recipe.titre);
    const imagePath = `../Photos/${imageName}`;

    div.innerHTML = `
      <div class="card-image">
        <img src="${imagePath}" onerror="this.src='../../ressources/empty.jpg'">
      </div>
      <h3>${recipe.titre}</h3>
      <p><strong>Préparation:</strong> ${recipe.preparation}</p>
      <p><strong>Ingrédients:</strong> ${recipe.ingredients}</p>
      <form action="../backend/dashboard.php" method="POST">
        <input type="hidden" name="recipe_id" value="${recipe.id}">
        <button name="action" value="favoris" class="btn-favoris">
          Ajouter aux favoris
        </button>
      </form>
    `;
    return div;
  }

  function generateImageName(titre) {
    const words = titre.trim().split(/\s+/);
    let base = words[0];
    if (words[1]) base += " " + words[1];
    base = base.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
    base = base.replace(/[^a-zA-Z0-9 ]/g, "");
    base = base.replace(/\s+/g, "_");
    base = base.toLowerCase();
    base = base.charAt(0).toUpperCase() + base.slice(1);
    return base + ".jpg";
  }
});
