<?php
// Définit le code de statut HTTP à 404
http_response_code(404);

// Dossier du site : sert à garder les liens et Style.css valides quand 404.php est affichée par Apache pour une adresse inexistante
$base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
$titre_page = 'Page non trouvée - Erreur 404';

// Même en-tête (menu) que les autres pages
include(__DIR__ . "/head.php");
?>

<div class="container section center-container text-center">

    <p class="number display-1">404</p>
    <h1>Oups, page introuvable</h1>
    <p class="hero-subtitle">La ressource que vous recherchez n'existe pas ou a été déplacée.</p>

    <a href="index.php?page=accueil">
        <button class="btn btn-danger">
            Retour à l'accueil
        </button>
    </a>

</div>

<?php
// Même pied de page que les autres pages
include(__DIR__ . "/footer.php");