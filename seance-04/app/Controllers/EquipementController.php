<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->requete->get('q');
        $etat = $this->requete->get('etat');

        if (!in_array($etat, Equipement::ETATS, true)) {
            $etat = '';
        }

        $this->vue('liste', [
            'equipements' => Equipement::tous($recherche, $etat),
            'recherche'   => $recherche,
            'etat'        => $etat,
            'etats'       => Equipement::ETATS,
            'filtre'      => $recherche !== '' || $etat !== '',
        ], 'Équipements | ' . NOM_APPLICATION);
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if ($equipement === false) {
            $this->erreur(404, "L'equipement n'existe pas.");
        }

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], $equipement['reference'] . ' | ' . $equipement['designation']);
    }

    public function api(): void
    {
        $this->json(Equipement::tous($this->requete->get('q')));
    }
}
