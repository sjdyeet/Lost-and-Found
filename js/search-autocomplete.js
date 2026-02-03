/**
 * Autocomplete Search Functionality
 * Uses Fetch API for Ajax requests
 */

document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.getElementById("searchInput");
  const searchResults = document.getElementById("searchResults");
  const searchForm = searchInput ? searchInput.closest("form") : null;
  let searchTimeout;

  if (!searchInput) return;

  // Close autocomplete when form is submitted
  if (searchForm) {
    searchForm.addEventListener("submit", function () {
      searchResults.style.display = "none";
    });
  }

  // Listen for input changes
  searchInput.addEventListener("input", function (e) {
    const query = e.target.value.trim();

    // Clear previous timeout
    clearTimeout(searchTimeout);

    // Hide results if query is too short
    if (query.length < 2) {
      searchResults.style.display = "none";
      return;
    }

    // Debounce the search (wait 300ms after user stops typing)
    searchTimeout = setTimeout(function () {
      performSearch(query);
    }, 300);
  });

  // Perform Ajax search
  function performSearch(query) {
    // Show loading state
    searchResults.innerHTML = '<div class="search-loading">Searching...</div>';
    searchResults.style.display = "block";

    // Make Ajax request using Fetch API
    fetch("api/search_autocomplete.php?q=" + encodeURIComponent(query))
      .then((response) => {
        if (!response.ok) {
          throw new Error("Network response was not ok");
        }
        return response.json();
      })
      .then((data) => {
        displayResults(data);
      })
      .catch((error) => {
        console.error("Search error:", error);
        // Just hide the results instead of showing error
        searchResults.style.display = "none";
      });
  }

  // Display search results
  function displayResults(items) {
    if (items.length === 0) {
      searchResults.innerHTML =
        '<div class="search-no-results">No items found</div>';
      return;
    }

    let html = '<div class="search-results-list">';

    items.forEach((item) => {
      const typeLabel = item.type === "lost" ? "Lost" : "Found";
      const labelClass =
        item.type === "lost" ? "search-type-lost" : "search-type-found";

      html += `
                <a href="preview.php?id=${item.id}&type=${item.type}" class="search-result-item">
                    <img src="uploads/${item.image}" alt="${escapeHtml(item.name)}" class="search-result-img">
                    <div class="search-result-info">
                        <div class="search-result-name">${escapeHtml(item.name)}</div>
                        <div class="search-result-category">${escapeHtml(item.category)} <span class="${labelClass}">${typeLabel}</span></div>
                    </div>
                </a>
            `;
    });

    html += "</div>";
    searchResults.innerHTML = html;
  }

  // Escape HTML to prevent XSS
  function escapeHtml(text) {
    const map = {
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#039;",
    };
    return text.replace(/[&<>"']/g, (m) => map[m]);
  }

  // Close results when clicking outside
  document.addEventListener("click", function (e) {
    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
      searchResults.style.display = "none";
    }
  });

  // Show results when focusing on search input (if has results)
  searchInput.addEventListener("focus", function () {
    if (searchResults.innerHTML && searchInput.value.length >= 2) {
      searchResults.style.display = "block";
    }
  });
});
