document.addEventListener("DOMContentLoaded", () => {
  const includeInput = document.querySelector("#include-input");
  const excludeInput = document.querySelector("#exclude-input");
  const includeBox = document.querySelector("#include-tags");
  const excludeBox = document.querySelector("#exclude-tags");
  const cardsContainer = document.querySelector("#cards-container");

  let includes = [];
  let excludes = [];

  setupAutocomplete(includeInput, "include");
  setupAutocomplete(excludeInput, "exclude");

  function triggerSearch() {
    fetch(
      `../backend/search_recipes.php?include=${encodeURIComponent(
        includes.join(",")
      )}&exclude=${encodeURIComponent(excludes.join(","))}`
    )
      .then((res) => res.json())
      .then((recipes) => {
        cardsContainer.innerHTML = "";
        if (recipes.length === 0) {
          cardsContainer.innerHTML = "<p>Aucune recette trouvée.</p>";
          return;
        }
        recipes.forEach((r) => cardsContainer.appendChild(createRecipeCard(r)));
      });
  }

  function addTag(value, type) {
    const list = type === "include" ? includes : excludes;
    const box = type === "include" ? includeBox : excludeBox;

    if (list.includes(value)) return;

    list.push(value);

    const tag = document.createElement("div");
    tag.className = "tag";
    tag.innerHTML = `
      ${value}
      <button>&times;</button>
    `;

    tag.querySelector("button").onclick = () => {
      list.splice(list.indexOf(value), 1);
      tag.remove();
      triggerSearch();
    };

    box.insertBefore(tag, box.querySelector("input"));
    triggerSearch();
  }

  function setupAutocomplete(input, type) {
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

            el.onclick = () => {
              addTag(item, type);
              input.value = "";
              dropdown.innerHTML = "";
            };

            dropdown.appendChild(el);
          });
        });
    });

    document.addEventListener("click", (e) => {
      if (!input.contains(e.target)) dropdown.innerHTML = "";
    });
  }

  function createRecipeCard(recipe) {
    const div = document.createElement("div");
    div.className = "card";

    const imageName = generateImageName(recipe.titre);

    div.innerHTML = `
      <div class="card-image">
        <img src="../Photos/${imageName}" onerror="this.src='../../ressources/empty.jpg'">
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
