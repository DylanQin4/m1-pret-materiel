<?php

namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete) {}

    protected function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
    {
        vue($gabarit, $donnees, $titre);
    }

    protected function rediriger(string $chemin, int $code = 303, array $parametres = []): never
    {
        rediriger($chemin, $code, $parametres);
    }

    public function erreur(int $code, string $message): never
    {
        erreur($code, $message);
    }

    protected function json(mixed $donnees, int $code = 200): void
    {
        $texte = json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        http_response_code($code);
        header('Content-Type: application/json; charset=UTF-8');
        echo $texte;
    }
}
