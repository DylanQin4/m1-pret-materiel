<?php

namespace App\Core;

class Router
{
    public function __construct(private array $routes) {}

    public function repartir(Request $requete): void
    {
        $cheminConnu = false;

        foreach ($this->routes as [$methode, $motif, $action]) {
            if (preg_match($motif, $requete->chemin(), $trouve) !== 1) {
                continue;
            }
            $cheminConnu = true;

            if ($methode !== $requete->methode()) {
                continue;
            }

            array_shift($trouve);
            $parametres = array_map('intval', $trouve);

            [$classe, $nomMethode] = $action;
            $controleur = new $classe($requete);
            $controleur->$nomMethode(...$parametres);
            return;
        }

        $controleur = new Controller($requete);

        if ($cheminConnu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
