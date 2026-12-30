# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU001792 |
| **Nom et prénom** | QIN Dylan |
| **Date** | 30/12/2026 |
| **Durée réelle** | 5h |
| **Dépôt public** | https://github.com/DylanQin4/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | Linux et 8.5 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
  1. Le chargeur automatique (app/autoload.php) : Composer peut le generer.
  2. La fonction verifier() et le script de tests : PHPUnit.
  3. Le routeur (app/Core/Router.php) : FastRoute ou Symfony Routing.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 16:00 | 1 | section `autoload` (PSR-4) dans `composer.json` pour associer `App\` au dossier `app/`, `composer dump-autoload`, `app/autoload.php` supprime et remplace par `vendor/autoload.php` dans `public/index.php`, `init.php` et `tests/modeles.php`, 16 tests reussis | Aucune | |
| 16:35 | 2 | `Flight::start()` dans `public/index.php`, routes de `config/routes.php` remplacees par `Flight::route()` avec la contrainte `@id:[0-9]+`, parametres lus avec `Flight::request()` (`query` et `data`), controleurs sans heritage qui appellent les fonctions de `helpers.php`, `Router.php`, `Request.php` et `Controller.php` supprimes, test des adresses `/`, `/equipements`, `/equipements/2` et `/equipements/abc` | Aucune | |
| 18:00 | 3 | `afficher()` avec deux `Flight::render()` (la vue dans la variable `contenu`, puis `layout`), `erreur()` avec `Flight::halt()`, pages 404 et 405 avec `Flight::map()` (`notFound` et `methodNotFound`), `Flight::redirect()` apres un pret ou un retour, `parametre()` pour lire `query` sans erreur, `$id` recu en texte puis converti dans `retour()`, `chemin_courant()` avec `Flight::request()->url`, anciennes fonctions `vue()` et `rediriger()` supprimees, 16 tests reussis | Aucune | |
| 19:15 | 4 | tableau de comparaison entre la seance 4 et Flight (8 fonctions), estimation des lignes supprimees, conclusion sur ce que fait Flight et ce qui reste a ecrire | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient la liste exacte de toutes les bibliotheques installees, avec leur version precise. On le met dans Git pour eviter que le projet pourrait marcher chez moi et pas chez quelqu'un d'autre.

> `composer install` installe les versions exactes ecrites dans composer.lock. On l'utilise quand on recupere le projet ou quand on le met sur un serveur. `composer update` cherche les versions les plus recentes autorisees par composer.json, les installe, puis modifie composer.lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight. Dans routes.php, on donne seulement le nom de la classe et de la methode, par exemple [EquipementController::class, 'detail']. Quand la route correspond, Flight fait le new et appelle la methode. avant, c'etait notre fichier Router qui faisait ce travail avec new $classe().

> On obtient une erreur 500, car flight donne les parametres de l'adresse en texte. La solution est de declarer string $id, puis de convertir avec (int) $id.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil avec le menu | Oui |
| `GET /equipements/2` | 200, fiche de l'equipement 2 | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » (`notFound`, car aucune route ne correspond) | Oui |
| `GET /equipements/999` | 404, « L'equipement n'existe pas. » (`erreur()` appelee par le controleur) | Oui |
| `POST /prets/nouveau` avec des données invalides | 422, formulaire re-affiche avec les messages d'erreur | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers `/equipements/{id}` | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405 | Oui |
| `php tests/modeles.php` | 16 reussites, 0 echec | Oui |

---

## Partie 4

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `Request::methode()` et `Request::chemin()` | Flight les lit lui-meme ; `Flight::request()->url` pour le menu | ~10 |
| Correspondance des routes | Boucle `foreach` avec `preg_match` dans `Router` | `Flight::route('GET /equipements', ...)` | ~30 |
| Paramètres d'URL | `(\d+)`, puis `array_shift` et `intval` dans le `Router` | `@id:[0-9]+` ; la methode recoit une chaine et la convertit | ~5 |
| Lecture de GET et POST | `Request::get()` et `Request::post()` | `Flight::request()->query` et `->data` | ~15 |
| Rendu des vues | `vue()` avec `extract`, `ob_start` et `ob_get_clean` | `afficher()` avec deux `Flight::render()` | ~10 |
| Réponses 404 et 405 | `$cheminConnu` dans le `Router`, puis `erreur()` | `Flight::map()` avec `notFound` et `methodNotFound`, puis `erreur()` | ~5 |
| Redirection | `rediriger()` avec `header()` et `exit` | `Flight::redirect()` | ~10 |
| Chargement des classes | `app/autoload.php` avec `spl_autoload_register` | `vendor/autoload.php`, genere par Composer (pas par Flight) | ~10 |

> Conclusion: Flight s'occupe de la partie technique : lire la requete, trouver la bonne route, creer le controleur, afficher les vues et faire les redirections. Composer charge les classes automatiquement. J'ai donc pu supprimer environ 85 lignes de code.
>
> Il me reste a ecrire ce qui est propre a mon application : les modeles avec le SQL, la validation du formulaire, les pages HTML et les regles.

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `500 Internal Server Error` (page sans detail) | Flight attrape les erreurs, et `flight.log_errors` est a `false` par defaut : le vrai message n'est affiche nulle part | Ajout de `Flight::set('flight.log_errors', true);` dans `public/index.php` : le message s'affiche dans le terminal du serveur | Activer `flight.log_errors` des le debut du projet |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
