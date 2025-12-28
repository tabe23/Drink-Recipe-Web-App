// file: sidemenu.js
document.addEventListener("DOMContentLoaded", () => {
  const rootList = document.getElementById("ingredient-list");
  const cardsContainer = document.getElementById("cards-container");
  let lastClickedButton = null;

  // Load top categories
  fetch("../backend/get_top_categories.php")
    .then((res) => res.json())
    .then((data) => {
      data.forEach((cat) => {
        const node = createCategoryNode(cat.nom);
        rootList.appendChild(node);

        // AUTO-CLICK "Aliment" on page load
        if (cat.nom.toLowerCase() === "aliment") {
          const btn = node.querySelector("button.sidebar-item");
          setTimeout(() => btn.click(), 0);
        }
      });
    });

  // Load all recipes initially
  loadRecipes("all");

  function createCategoryNode(name) {
    const li = document.createElement("li");
    const button = document.createElement("button");
    button.classList.add("sidebar-item");
    button.textContent = name;

    const subUl = document.createElement("ul");
    subUl.classList.add("subcat");
    subUl.style.display = "none";

    button.addEventListener("click", () => {
      // Highlight current category
      if (lastClickedButton) lastClickedButton.classList.remove("active");
      button.classList.add("active");
      lastClickedButton = button;

      // Filter recipes including all descendants
      filterRecipes(name);

      // Close unrelated branches
      closeUnrelatedBranches(li);

      // Toggle sublist
      if (subUl.style.display === "none") {
        subUl.style.display = "block";
        loadChildren(name, subUl);
      } else {
        subUl.style.display = "none";
        subUl.innerHTML = "";
      }
    });

    li.appendChild(button);
    li.appendChild(subUl);
    return li;
  }

  function closeUnrelatedBranches(currentLi) {
    // Start from root and recursively close siblings that are not ancestors of currentLi
    const allLis = rootList.querySelectorAll("li");
    allLis.forEach((li) => {
      if (!li.contains(currentLi) && li !== currentLi) {
        const ul = li.querySelector("ul.subcat");
        if (ul) {
          ul.style.display = "none";
          ul.innerHTML = "";
        }
        const btn = li.querySelector("button.sidebar-item");
        if (btn) btn.classList.remove("active");
      }
    });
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
      })
      .catch((err) => console.error("Error loading children:", err));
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
      })
      .catch((err) => console.error("Error loading recipes:", err));
  }

  function filterRecipes(ingredient) {
    loadRecipes(ingredient);
  }

  function createRecipeCard(recipe) {
    const div = document.createElement("div");
    div.className = "card";

    // Generate image name like PHP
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
