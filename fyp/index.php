<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BUKC Final Year Project Search Engine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <nav class="navbar">
      <div class="container-fluid justify-content-center">
        <a class="navbar-brand" href="#">
          <i class="fas fa-graduation-cap"></i>
          BUKC Project Search
        </a>
      </div>
    </nav>
    
    <section class="search_section">
      <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
      </div>
      
      <div class="logo-container">
        <img src="bukc.jpg" alt="BUKC Logo">
      </div>
      <h1 class="mb-3">Discover Projects</h1>
      <p class="mb-4">Explore innovative final year projects from BUKC students. Search by title, year, technology, or keywords to find inspiring work.</p>
      
      <form class="search-form" method="GET" action="search.php">
        <input class="form-control me-2" type="search" name="query" placeholder="Search by project title, technology, or year...">
        <button class="btn" type="submit">
          <i class="fas fa-search"></i>
        </button>
      </form>
    </section>
    
    <footer>
      <p>&copy; 2023 BUKC Final Year Project Search Engine. All rights reserved.</p>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-1CmE+AtpL4dpx8pFR3HX6p9qJp0H8LZl5F+UAd33VnKGcZQJ8qKzVJqZJwJwJkZ4" crossorigin="anonymous"></script>
  </body>
</html>