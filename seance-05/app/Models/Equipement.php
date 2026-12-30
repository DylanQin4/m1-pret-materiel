<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public const ETATS = ['Disponible', 'Prêté', 'En panne'];

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = '', string $etat = ''): array
    {
        $conditions = [];
        $params = [];

        if ($recherche !== '') {
            $conditions[] = 'designation LIKE :recherche';
            $params[':recherche'] = '%' . $recherche . '%';
        }
        if ($etat !== '') {
            $conditions[] = 'etat = :etat';
            $params[':etat'] = $etat;
        }

        $sql = 'SELECT * FROM equipements';
        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY reference';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        return Database::connexion()
            ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
            ->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            "SELECT 1 FROM equipements WHERE id = :id AND etat = 'Disponible'"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() !== false;
    }

    public static function decompte(): array
    {
        $nombres = Database::connexion()
            ->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')
            ->fetchAll(PDO::FETCH_KEY_PAIR);

        return array_merge(['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0], $nombres);
    }
}
