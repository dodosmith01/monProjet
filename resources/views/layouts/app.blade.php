<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Projet</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #2c3e50;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <span class="text-light">mon</span><span class="text-warning">Projet</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link px-3 hover-underline" href="accueil">Accueil</a></li>
                <li class="nav-item"><a class="nav-link px-3 hover-underline" href="services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="apropos">À propos</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">

    {{--debut du contenu--}}
        @yield('contenu')
    {{--fin du contenu--}}

</div>

<footer class="bg-white text-center py-3 border-top">
  <div class="container">
    <small>&copy; 2025 MonSite</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>