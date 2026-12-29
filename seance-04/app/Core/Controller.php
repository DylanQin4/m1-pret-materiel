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
}
