<?php
session_start();
require_once("info_bdd.php");

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'ajouter' && $id > 0) {
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]++;
    } else {
        $_SESSION['panier'][$id] = 1;
    }
    header("location:index.php?page=panier");
    exit();
}

if ($action === 'moins' && $id > 0) {
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]--;
        if ($_SESSION['panier'][$id] <= 0) {
            unset($_SESSION['panier'][$id]);
        }
    }
    header("location:index.php?page=panier");
    exit();
}

if ($action === 'supprimer' && $id > 0) {
    unset($_SESSION['panier'][$id]);
    header("location:index.php?page=panier");
    exit();
}

if ($action === 'vider') {
    $_SESSION['panier'] = [];
    header("location:index.php?page=panier");
    exit();
}

if ($action === 'valider') {
    if (empty($_SESSION['panier'])) {
        header("location:index.php?page=panier");
        exit();
    }

    if (!isset($_SESSION['idClient'])) {
        // urlencode() encode le message pour qu'il ne puisse pas modifier l'URL de redirection
        header("location:index.php?page=connexion_client&erreur=" . urlencode("Connectez-vous pour commander"));
        exit();
    }

    $idClient = $_SESSION['idClient'];
    $date = date('Y-m-d');
    $idStatut = 'ENC';

    $reqCmd = $mon_pdo->prepare("INSERT INTO commande (idClient, idStatut, dateCommande) VALUES (?, ?, ?)");
    $reqCmd->execute([$idClient, $idStatut, $date]);
    $noCommande = $mon_pdo->lastInsertId();

    $reqContenir = $mon_pdo->prepare("INSERT INTO contenir (noCommande, numProduit, quantite) VALUES (?, ?, ?)");
    foreach ($_SESSION['panier'] as $prodId => $qte) {
        $reqContenir->execute([$noCommande, $prodId, $qte]);
    }

    $_SESSION['panier'] = [];

    // Le numéro de commande vient de la base de données : urlencode() l'encode avant de l'ajouter à l'URL
    header("location:index.php?page=commande_succes&num=" . urlencode($noCommande));
    exit();
}