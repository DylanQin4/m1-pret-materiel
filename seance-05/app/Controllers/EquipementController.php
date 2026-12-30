<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = $this->parametre('q');
        $etat = $this->parametre('etat');

        if (!in_array($etat, Equipement::ETATS, true)) {
            $etat = '';
        }

        afficher('liste', [
            'equipements' => Equipement::tous($recherche, $etat),
            'recherche'   => $recherche,
            'etat'        => $etat,
            'etats'       => Equipement::ETATS,
            'filtre'      => $recherche !== '' || $etat !== '',
        ], 'Équipements | ' . NOM_APPLICATION);
    }

    public function detail(string $id): void
    {
        $id = (int)$id;
        $equipement = Equipement::trouver($id);

        if ($equipement === false) {
            erreur(404, "L'equipement n'existe pas.");
        }

        afficher('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], $equipement['reference'] . ' | ' . $equipement['designation']);
    }

    public function api(): void
    {
        $this->json(Equipement::tous($this->parametre('q')));
    }

    public function apiDetail(string $id): void
    {
        $equipement = ctype_digit($id) ? Equipement::trouver((int) $id) : false;

        if ($equipement === false) {
            $this->json(['erreur' => "L'équipement n'existe pas."], 404);
            return;
        }

        $this->json($equipement);
    }

    private function json(array $donnees, int $code = 200): void
    {
        Flight::json($donnees, $code, true, 'utf-8', JSON_UNESCAPED_UNICODE);
    }

    private function parametre(string $cle): string
    {
        $valeur = Flight::request()->query->$cle ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }
}
