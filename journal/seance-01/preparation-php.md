# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU001792 |
| **Système** (Windows, macOS, Linux et version) | Linux |
| **Méthode d'installation** | apt |
| **Durée de l'installation** | environ 5min |

## Résultats des tests

**Test 1, `php -v` :**

PHP 8.5.4 (cli) (built: Dec 17 2026 12:10:49) (NTS)
Copyright (c) The PHP Group
Built by Ubuntu
Zend Engine v4.5.4, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.4, Copyright (c), by Zend Technologies

**Test 2, extensions :**

$ php -m | grep -i -E "pdo_sqlite|sqlite3|mbstring"
mbstring
pdo_sqlite
sqlite3

**Test 3, `php test.php` :**

PHP 8.5.4 fonctionne
SQLite OK : Aina

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée : aucun
