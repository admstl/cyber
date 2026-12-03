<?php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createUnsafeImmutable(__DIR__);
$dotenv->load();
$dotenv->required(['HASH_KEY', 'ENCRYPTION_KEY'])->notEmpty();

// Poivre : secret commun à tous les comptes, stocké dans le .env et jamais en base
// Une constante est lisible partout, y compris à l'intérieur des fonctions
define('HASH_KEY', getenv('HASH_KEY'));
// Clé de chiffrement des données personnelles
define('CLE_CHIFFREMENT', getenv('ENCRYPTION_KEY'));

// Sel : valeur aléatoire propre à chaque compte, stockée en clair dans la base
function generer_sel(): string
{
    return bin2hex(random_bytes(16));
}

function hasher_mdp(string $mdp, string $sel): string
{
    return password_hash(hash_hmac('sha256', $sel . $mdp, HASH_KEY), PASSWORD_DEFAULT);
}

function verifier_mdp(string $mdp, string $sel, string $hash): bool
{
    return password_verify(hash_hmac('sha256', $sel . $mdp, HASH_KEY), $hash);
}

function chiffrer_donnee(string $donnee): string
{
    $iv = random_bytes(12);
    $chiffre = openssl_encrypt($donnee, 'aes-256-gcm', CLE_CHIFFREMENT, 0, $iv, $tag);
    return base64_encode($iv . $tag . $chiffre);
}

function dechiffrer_donnee(string $donnee_chiffree): string
{
    $brut = base64_decode($donnee_chiffree);
    $iv = substr($brut, 0, 12);
    $tag = substr($brut, 12, 16);
    $chiffre = substr($brut, 28);
    $claire = openssl_decrypt($chiffre, 'aes-256-gcm', CLE_CHIFFREMENT, 0, $iv, $tag);
    if ($claire === false) {
        throw new Exception("Déchiffrement impossible");
    }
    return $claire;
}
