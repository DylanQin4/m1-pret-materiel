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
        $q = $this->parametre('q');
        $recherche = is_string($q) ? trim($q) : '';

        Flight::json(Equipement::tous($recherche), 200, true, 'utf-8', JSON_UNESCAPED_UNICODE);
    }

    private function parametre(string $cle): string
    {
        $valeur = Flight::request()->query->$cle ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }
}
