<?php

namespace App\Models;

use App\Core\Database;
use DateTime;
use RuntimeException;
use Throwable;

class Pret
{
    const DUREE_MAX_JOURS = 14;

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs['emprunteur'] = 'Votre nom est requis';
        } elseif (!preg_match("/^[\p{L}' -]*$/u", $valeurs['emprunteur'])) {
            $erreurs['emprunteur'] = 'Seuls les lettres, les espaces, les tirets et les apostrophes sont autorisés';
        }

        if ($valeurs['email'] === '') {
            $erreurs['email'] = 'Votre email est requis';
        } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "Format d'email invalide";
        }

        if ($valeurs['equipement_id'] === '') {
            $erreurs['equipement_id'] = "L'équipement est requis";
        } else {
            $id = filter_var($valeurs['equipement_id'], FILTER_VALIDATE_INT);
            if ($id === false || !Equipement::estDisponible($id)) {
                $erreurs['equipement_id'] = "L'équipement n'est pas disponible";
            }
        }

        if ($valeurs['date_sortie'] === '') {
            $erreurs['date_sortie'] = 'La date de sortie est requise';
        } elseif (!self::estDateValide($valeurs['date_sortie'])) {
            $erreurs['date_sortie'] = 'Date de sortie invalide';
        }

        if ($valeurs['date_retour'] === '') {
            $erreurs['date_retour'] = 'La date de retour est requise';
        } elseif (!self::estDateValide($valeurs['date_retour'])) {
            $erreurs['date_retour'] = 'Date de retour invalide';
        } elseif (!isset($erreurs['date_sortie'])) {
            $limite = (new DateTime($valeurs['date_sortie']))
                ->modify('+' . self::DUREE_MAX_JOURS . ' days')
                ->format('Y-m-d');

            if ($valeurs['date_retour'] < $valeurs['date_sortie']) {
                $erreurs['date_retour'] = 'La date de retour prevue ne doit pas etre anterieure à la date de sortie';
            } elseif ($valeurs['date_retour'] > $limite) {
                $erreurs['date_retour'] = 'Un pret ne peut pas depasser ' . self::DUREE_MAX_JOURS . ' jours';
            }
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'"
            );
            $stmt->execute([':id' => (int) $valeurs['equipement_id']]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException("L'équipement n'est plus disponible");
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour, :remarques)'
            );
            $stmt->execute([
                ':equipement_id' => (int) $valeurs['equipement_id'],
                ':emprunteur'    => $valeurs['emprunteur'],
                ':email'         => $valeurs['email'],
                ':date_sortie'   => $valeurs['date_sortie'],
                ':date_retour'   => $valeurs['date_retour'],
                ':remarques'     => $valeurs['remarques'],
            ]);

            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function rendre(int $id): int|false
    {
        $pdo = Database::connexion();

        $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $pret = $stmt->fetch();

        if ($pret === false) {
            return false;
        }

        $equipementId = (int) $pret['equipement_id'];
        if ($pret['date_retour_effective'] !== null) {
            return $equipementId;
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :date WHERE id = :id');
            $stmt->execute([':date' => date('Y-m-d'), ':id' => $id]);

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Disponible' WHERE id = :id AND etat = 'Prêté'"
            );
            $stmt->execute([':id' => $equipementId]);

            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }

        return $equipementId;
    }

    private static function estDateValide(string $texte): bool
    {
        $date = DateTime::createFromFormat('Y-m-d', $texte);
        return $date !== false && $date->format('Y-m-d') === $texte;
    }
}
