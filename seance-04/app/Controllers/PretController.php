<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use Throwable;

class PretController extends Controller
{
    private const CHAMPS = ['emprunteur', 'email', 'equipement_id', 'date_sortie', 'date_retour', 'remarques'];

    public function formulaire(): void
    {
        $this->afficherFormulaire(['equipement_id' => $this->requete->get('equipement')]);
    }

    public function enregistrer(): void
    {
        $valeurs = [];
        foreach (self::CHAMPS as $champ) {
            $valeurs[$champ] = $this->requete->post($champ);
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

        $this->rediriger('/equipements/' . (int) $valeurs['equipement_id']);
    }

    public function retour(int $id): void
    {
        try {
            $equipementId = Pret::rendre($id);
        } catch (Throwable $exception) {
            error_log($exception->getMessage());
            $this->erreur(500, "Le retour n'a pas pu etre enregistre.");
        }

        if ($equipementId === false) {
            $this->erreur(404, "Ce pret n'existe pas.");
        }

        $this->rediriger('/equipements/' . $equipementId);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs = [], int $code = 200): void
    {
        http_response_code($code);
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs'     => array_merge(array_fill_keys(self::CHAMPS, ''), $valeurs),
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt | ' . NOM_APPLICATION);
    }
}
