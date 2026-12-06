(function () {
  var books = [];
  var listElement = document.getElementById("book-list");
  var searchInput = document.getElementById("search-input");
  var categorySelect = document.getElementById("category-select");
  var clearButton = document.getElementById("clear-button");
  var resultCount = document.getElementById("result-count");
  var emptyMessage = document.getElementById("empty-message");

  function createBookCard(book) {
    var card = document.createElement("article");
    card.className = "card";

    var title = document.createElement("h3");
    title.textContent = book.title;

    var author = document.createElement("p");
    author.textContent = "by " + book.author;

    var details = document.createElement("p");
    details.className = "meta";
    details.textContent = book.category + " \u00b7 " + book.year + " \u00b7 Shelf " + book.shelf;

    var status = document.createElement("span");
    status.className = "badge " + (book.available ? "available" : "unavailable");
    status.textContent = book.available ? "Available" : "Checked out";

    card.appendChild(title);
    card.appendChild(author);
    card.appendChild(details);
    card.appendChild(status);
    return card;
  }

  function fillCategories() {
    var categories = [];
    books.forEach(function (book) {
      if (categories.indexOf(book.category) === -1) {
        categories.push(book.category);
      }
    });
    categories.sort();
    categories.forEach(function (category) {
      var option = document.createElement("option");
      option.value = category;
      option.textContent = category;
      categorySelect.appendChild(option);
    });
  }

  function render() {
    var query = searchInput.value.trim().toLowerCase();
    var category = categorySelect.value;

    var matches = books.filter(function (book) {
      var matchesText =
        book.title.toLowerCase().indexOf(query) !== -1 ||
        book.author.toLowerCase().indexOf(query) !== -1;
      var matchesCategory = category === "" || book.category === category;
      return matchesText && matchesCategory;
    });

    listElement.innerHTML = "";
    matches.forEach(function (book) {
      listElement.appendChild(createBookCard(book));
    });

    resultCount.textContent = "Showing " + matches.length + " of " + books.length + " books";
    emptyMessage.hidden = matches.length !== 0;
  }

  function clearFilters() {
    searchInput.value = "";
    categorySelect.value = "";
    render();
  }

  function showLoadError() {
    resultCount.textContent = "";
    emptyMessage.textContent = "The catalog could not be loaded. Run the site through the PHP server as described in the README.";
    emptyMessage.hidden = false;
  }

  searchInput.addEventListener("input", render);
  categorySelect.addEventListener("change", render);
  clearButton.addEventListener("click", clearFilters);

  fetch("data/books.json")
    .then(function (response) {
      if (!response.ok) {
        throw new Error("Request failed");
      }
      return response.json();
    })
    .then(function (data) {
      books = data;
      fillCategories();
      render();
    })
    .catch(showLoadError);
})();
