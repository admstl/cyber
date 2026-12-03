<?php
session_start();

// Liste des pages qu'on accepte d'inclure : elle protège include() contre un nom de fichier choisi par l'utilisateur
$pages_autorisees = [
    'accueil', 'produit', 'contact', 'connexion', 
    'connexion_client', 'inscription_client', 'admin', 
    'detailproduit', 'apropos', 'mention', 'panier', 
    'commande_succes', 'compte', 'confidentialite'
];

$page = $_GET["page"] ?? 'accueil';

// Page inconnue : on affiche la page 404 avec le vrai code HTTP 404, sans rediriger vers l'accueil
if (!is_string($page) || !in_array($page, $pages_autorisees, true) || !file_exists($page . ".php")) {
    include("404.php");
    exit();
}

include("head.php");
include($page . ".php");

include("footer.php");
