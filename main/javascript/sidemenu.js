document.addEventListener("DOMContentLoaded", () => {
  const rootList = document.getElementById("ingredient-list");
  const cardsContainer = document.getElementById("cards-container");

  // Load top categories
  fetch("../backend/get_top_categories.php")
    .then((res) => res.json())
    .then((data) => {
      data.forEach((cat) => rootList.appendChild(createCategoryNode(cat.nom)));
    });

  // Load all recipes initially
  loadRecipes("all");

  function createCategoryNode(name) {
    const li = document.createElement("li");
    const button = document.createElement("button");
    button.classList.add("sidebar-item");
    button.textContent = name;

    const subUl = document.createElement("ul");
    subUl.style.display = "none";

    button.addEventListener("click", () => {
      filterRecipes(name);
      subUl.style.display = subUl.style.display === "none" ? "block" : "none";
      if (subUl.style.display === "block") loadChildren(name, subUl);
    });

    li.appendChild(button);
    li.appendChild(subUl);
    return li;
  }

  function loadChildren(parentName, container) {
    fetch(
      `../backend/get_children.php?parent=${encodeURIComponent(parentName)}`
    )
      .then((res) => res.json())
      .then((children) => {
        container.innerHTML = "";
        children.forEach((child) =>
          container.appendChild(createCategoryNode(child))
        );
      });
  }

  function loadRecipes(ingredient) {
    const url =
      ingredient === "all"
        ? "../backend/get_recipes_by_ingredient.php?ingredient=all"
        : `../backend/get_recipes_by_ingredient.php?ingredient=${encodeURIComponent(
            ingredient
          )}`;

    fetch(url)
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

  function filterRecipes(ingredient) {
    loadRecipes(ingredient);
  }

  function createRecipeCard(recipe) {
    const div = document.createElement("div");
    div.className = "card";
    div.innerHTML = `
      <div class="card-image">
        <img src="../Photos/${recipe.titre
          .toLowerCase()
          .replace(/\s+/g, "_")}.jpg"
             onerror="this.src='../../ressources/empty.jpg'">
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
});
