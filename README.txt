Campus Library Hub

Group number: 1
Section: 121

Group members and contributions
- Mohammed Abdulruhman Aldowsari (ID 441014861): Ran the site locally with PHP, tested the pages and links, and took the PHP form screenshots.
- Mohammed Salem Shamlan (ID 443017022): Reviewed the JSON data file and the JavaScript search and filter.
- Abdullah Al Uriad (ID 444003056): Reviewed the PHP form validation and the GitHub repository.

GitHub repository (optional bonus): https://github.com/mohammed212543-debug/library-website

How to run the site
1. Install PHP (version 7.4 or later), or use XAMPP and place this folder in htdocs (for example C:\xampp\htdocs\library).
2. Extract the ZIP into a new folder.
3. Open a terminal in that folder and run: php -S localhost:8000
   With XAMPP, start Apache and open http://localhost/library/index.html instead.
4. Open http://localhost:8000/index.html in a browser. The first page is index.html.

Pages
- index.html: Home page with the site introduction
- listings.html: Catalog loaded from data/books.json with search and subject filter
- suggest.php: Book suggestion form processed by PHP
- about.html: Purpose and audience of the site

Data format: JSON (data/books.json)
