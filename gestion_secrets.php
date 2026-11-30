<?php
require_once __DIR__ . '/vendor/autoload.php';

// Chargement des variables d'environnement depuis le fichier .env
$cheminEnv = __DIR__ . '/.env';
if (file_exists($cheminEnv)) {
    $lignes = file($cheminEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lignes as $ligne) {
        $ligne = trim($ligne);
        if ($ligne === '' || strpos($ligne, '#') === 0 || strpos($ligne, '=') === false) {
            continue;
        }
        [$cle, $valeur] = explode('=', $ligne, 2);
        $cle = trim($cle);
        $valeur = trim($valeur);
        $_ENV[$cle] = $valeur;
        putenv("$cle=$valeur");
    }
}

// Récupération des clés secrètes globales
global $hash_key, $encryption_key;
$hash_key = $_ENV['HASH_KEY'] ?? getenv('HASH_KEY') ?: '';
$encryption_key = isset($_ENV['ENCRYPTION_KEY'])
    ? base64_decode($_ENV['ENCRYPTION_KEY'])
    : base64_decode(getenv('ENCRYPTION_KEY') ?: '');

// Génère un sel une valeur aléatoire de 32 caractères différente pour chaque compte
// Le sel est stocké en clair dans la base, à côté du mot de passe haché
function generer_sel(): string
{
    return bin2hex(random_bytes(16));
}

function hasher_mdp(string $mdp, string $sel): string
{
    global $hash_key;
    $prepare = hash_hmac('sha256', $sel . $mdp, $hash_key);
    return password_hash($prepare, PASSWORD_ARGON2ID);
}

function verifier_mdp(string $mdp, string $sel, string $hash): bool
{
    global $hash_key;
    // Même calcul que lors de la création du hash
    $prepare = hash_hmac('sha256', $sel . $mdp, $hash_key);
    // password_verify compare en temps constant
    return password_verify($prepare, $hash);
}

function chiffrer_donnee(string $donnee): string
{
    global $encryption_key;
    $iv = random_bytes(12);
    $tag = '';
    $chiffre = openssl_encrypt($donnee, 'aes-256-gcm', $encryption_key, OPENSSL_RAW_DATA, $iv, $tag);
    return base64_encode($iv . $tag . $chiffre);
}

function dechiffrer_donnee(string $donneeChiffree): string
{
    global $encryption_key;
    $binaire = base64_decode($donneeChiffree);
    $iv = substr($binaire, 0, 12);
    $tag = substr($binaire, 12, 16);
    $chiffre = substr($binaire, 28);
    $clair = openssl_decrypt($chiffre, 'aes-256-gcm', $encryption_key, OPENSSL_RAW_DATA, $iv, $tag);
    return $clair === false ? '' : $clair;
}