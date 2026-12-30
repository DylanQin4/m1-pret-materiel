<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $etat = Flight::request()->query->etat ?? '';

        if (!in_array($etat, Equipement::ETATS, true)) {
            $etat = '';
        }

        vue('liste', [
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

        vue('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], $equipement['reference'] . ' | ' . $equipement['designation']);
    }

    public function api(): void
    {
        $q = Flight::request()->query->q ?? '';
        $recherche = is_string($q) ? trim($q) : '';

        Flight::json(Equipement::tous($recherche), 200, true, 'utf-8', JSON_UNESCAPED_UNICODE);
    }
}
