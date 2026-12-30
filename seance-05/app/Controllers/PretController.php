<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;
use Throwable;

class PretController
{
    private const CHAMPS = ['emprunteur', 'email', 'equipement_id', 'date_sortie', 'date_retour', 'remarques'];

    public function formulaire(): void
    {
        $id = Flight::request()->query->equipement ?? '';
        $this->afficherFormulaire(['equipement_id' => is_string($id) ? trim($id) : '']);
    }

    public function enregistrer(): void
    {
        $valeurs = [];
        foreach (self::CHAMPS as $champ) {
            $valeur = Flight::request()->data->$champ ?? '';
            $valeurs[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        $erreurs = Pret::valider($valeurs);
        if ($erreurs) {
            $this->afficherFormulaire($valeurs, $erreurs, 422);
            return;
        }

        try {
            Pret::enregistrer($valeurs);
        } catch (Throwable $exception) {
            error_log($exception->getMessage());
            $this->afficherFormulaire($valeurs, ['Une erreur est survenue, reessayez plus tard'], 500);
            return;
        }

        Flight::redirect(url('/equipements/' . (int) $valeurs['equipement_id']));
    }

    public function retour(string $id): void
    {
        try {
            $equipementId = Pret::rendre((int) $id);
        } catch (Throwable $exception) {
            error_log($exception->getMessage());
            erreur(500, "Le retour n'a pas pu etre enregistre.");
        }

        if ($equipementId === false) {
            erreur(404, "Ce pret n'existe pas.");
        }

        Flight::redirect(url('/equipements/' . $equipementId));
    }

    private function afficherFormulaire(array $valeurs, array $erreurs = [], int $code = 200): void
    {
        Flight::response()->status($code);
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs'     => array_merge(array_fill_keys(self::CHAMPS, ''), $valeurs),
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt | ' . NOM_APPLICATION);
    }
}
