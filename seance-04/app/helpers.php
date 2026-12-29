<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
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

function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();
    require RACINE . '/app/Views/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    require RACINE . '/app/Views/layout.php';
}


function rediriger(string $chemin, int $code = 303, array $parametres = []): never
{
    header('Location: ' . url($chemin, $parametres), true, $code);
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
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
