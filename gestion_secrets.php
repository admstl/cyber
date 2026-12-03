<?php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createUnsafeImmutable(__DIR__);
$dotenv->load();
$dotenv->required(['HASH_KEY', 'ENCRYPTION_KEY'])->notEmpty();

// Poivre : secret commun à tous les comptes, stocké dans le .env et jamais en base
$hash_key = getenv('HASH_KEY');
$cle_chiffrement = getenv('ENCRYPTION_KEY');

// Sel : valeur aléatoire propre à chaque compte, stockée en clair dans la base
function generer_sel(): string
{
    return bin2hex(random_bytes(16));
}

function hasher_mdp(string $mdp, string $sel): string
{
    global $hash_key;
    return password_hash(hash_hmac('sha256', $sel . $mdp, $hash_key), PASSWORD_DEFAULT);
}

function verifier_mdp(string $mdp, string $sel, string $hash): bool
{
    global $hash_key;
    return password_verify(hash_hmac('sha256', $sel . $mdp, $hash_key), $hash);
}

function chiffrer_donnee(string $donnee): string
{
    global $cle_chiffrement;
    $iv = random_bytes(12);
    $chiffre = openssl_encrypt($donnee, 'aes-256-gcm', $cle_chiffrement, 0, $iv, $tag);
    return base64_encode($iv . $tag . $chiffre);
}

function dechiffrer_donnee(string $donnee_chiffree): string
{
    global $cle_chiffrement;
    $brut = base64_decode($donnee_chiffree);
    $iv = substr($brut, 0, 12);
    $tag = substr($brut, 12, 16);
    $chiffre = substr($brut, 28);
    $claire = openssl_decrypt($chiffre, 'aes-256-gcm', $cle_chiffrement, 0, $iv, $tag);
    if ($claire === false) {
        throw new Exception("Déchiffrement impossible");
    }
    return $claire;
}