<?php
function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function afficher(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

function erreur(int $code, string $message): never
{
    ob_start();
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    Flight::halt($code, ob_get_clean());
    exit;
}

function journaliser(): void
{
    $ligne = sprintf(
        "%s %s %s %d\n",
        date('Y-m-d H:i:s'),
        $_SERVER['REQUEST_METHOD'],
        chemin_courant(),
        http_response_code()
    );

    file_put_contents(FICHIER_JOURNAL, $ligne, FILE_APPEND | LOCK_EX);
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'theme-success',
        'Prêté'      => 'theme-warning',
        'En panne'   => 'theme-danger',
        default      => 'theme-secondary',
    };
}

function url(string $chemin = '/', array $parametres = []): string
{
    if (str_starts_with($chemin, '/')) {
        $url = $chemin;
    } else {
        $url = '/' . $chemin;
    }
    return $parametres ? $url . '?' . http_build_query($parametres) : $url;
}
