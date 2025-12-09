document.addEventListener("DOMContentLoaded", () => {
  const rootList = document.getElementById("ingredient-list");
  let lastClickedItem = null;

  // Load top-level categories
  fetch("../backend/get_top_categories.php")
    .then((res) => res.json())
    .then((data) => {
      data.forEach((cat) => {
        const li = createCategoryNode(cat.nom);
        rootList.appendChild(li);
      });
    })
    .catch((err) => console.error("Error loading top categories:", err));

  /**
   * Create a category node (button + sublist)
   */
  function createCategoryNode(name) {
    const li = document.createElement("li");

    // Clickable category button
    const button = document.createElement("button");
    button.classList.add("sidebar-item");
    button.textContent = name;

    // Child container
    const subUl = document.createElement("ul");
    subUl.classList.add("subcat");
    subUl.style.display = "none";

    /**
     * CLICK HANDLER — FIXED VERSION
     */
    button.addEventListener("click", () => {
      // Highlight current click
      if (lastClickedItem) lastClickedItem.classList.remove("active");
      button.classList.add("active");
      lastClickedItem = button;

      // Toggle submenu visibility
      if (subUl.style.display === "none") {
        // Close sibling submenus (same level only)
        const siblings = li.parentElement.querySelectorAll(
          ":scope > li > ul.subcat"
        );
        siblings.forEach((sibling) => {
          if (sibling !== subUl) {
            sibling.style.display = "none";
            sibling.innerHTML = "";
          }
        });

        // Open submenu and load children
        subUl.style.display = "block";
        loadChildren(name, subUl);
      } else {
        // Close this submenu
        subUl.style.display = "none";
        subUl.innerHTML = "";
      }
    });

    li.appendChild(button);
    li.appendChild(subUl);
    return li;
  }

  /**
   * Load children dynamically from backend
   */
  function loadChildren(parentName, container) {
    fetch(
      `../backend/get_children.php?parent=${encodeURIComponent(parentName)}`
    )
      .then((res) => res.json())
      .then((children) => {
        container.innerHTML = "";

        if (children.length === 0) {
          container.innerHTML = "<li><em>Aucun sous-ingrédient</em></li>";
          return;
        }

        children.forEach((child) => {
          container.appendChild(createCategoryNode(child));
        });
      })
      .catch((err) => console.error("Error loading children:", err));
  }
});
