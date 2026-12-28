# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU001792 |
| **Nom et prénom** | QIN Dylan |
| **Date** | 28/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/DylanQin4/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Linux et 8.5 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
  1. Le SQL, la logique et le HTML sont melanges dans le meme fichier (`liste.php`, `detail.php`, `formulaire.php`).
  2. Le tableau $couleurs est copie dans `liste.php` et `detail.php`. Si un etat change, il faut modifier les 2 fichiers.
  3. require db.php et $pdo = connecter() sont repetes dans chaque page.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 11:45 | 1 | Copie de `seance-02/` en `seance-03/`, `public/index.php` pour observer la requete, `chemin_courant()` dans `src/helpers.php`, constantes dans `src/config.php`, connexion PDO deplacee dans `src/db.php` et ouverte une seule fois avec `static` | `config.php` risque d'etre charge 2 fois | `require_once` a la place de `require` dans `src/db.php` |
| 19:20 | 2 | Motifs `(\d+)` dans `src/routes.php`, trous de `src/router.php` (`preg_match`, `intval`, 404, 405), actions provisoires dans `src/actions.php`, `public/index.php` appelle `repartir()` | Je ne comprenais pas la ligne `$action(...)` | J'ai demande une explication a une IA |
| 21:00 | 3 | Fonctions `vue()`, `url()`, `rediriger()`, `erreur()`, `classe_etat()` dans `src/helpers.php`, mise en page commune dans `templates/layout.php`, un gabarit par page, SQL et validation dans `src/actions.php`, route pour le retour d'un pret, `init.php` mis a jour, anciennes pages supprimees | Les pages liste et detail n'avaient pas de style | Le nom de la fonction `classe_etat()` etait mal ecrit dans `src/helpers.php` : PHP s'arretait avant `layout.php`. J'ai corrige le nom |
| 02:25 | 4 | Test des 9 requetes du tableau, comparaison du code attendu et du code obtenu (200, 303, 404, 405), aucun changement dans le code | Aucune | |
| 02:40 | 5 | Base deplacee dans `public/` et `DB_FILE` adapte, test de `/pret.sqlite`, puis test de `/src/db.php`, `/templates/layout.php` et `/data/pret.sqlite`, base remise dans `data/` et `DB_FILE` retabli | Aucune | |
| | 6 | | | |

### Questions posées par le TP

**Observation des requetes sur `/`, `/equipements`, `/equipements/3?q=cam` et `/n-importe-quoi`**
> Ce qui change : l'URI, le chemin et la requete. Ce qui reste identique : la methode (GET), et surtout le fichier execute, toujours public/index.php.

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant `rtrim`, `/equipements` et `/equipements/` donnent deux chemins differents. Si on compare le chemin avec `/equipements`, la version avec la barre a la fin ne correspond pas, donc on risque d'avoir une page 404 alors que c'est la meme page. Apres `rtrim`, la barre finale est enlevee, donc les deux adresses donnent `/equipements` et affichent la meme page.

> On met `public/` comme racine du serveur pour que le navigateur accede seulement aux fichiers de ce dossier. Si on mettait `seance-03/`, quelqu'un pourrait par exemple telecharger la base de donnees avec `/data/pret.sqlite`, ou lancer directement les fichiers de `src/`. Avec `public/`, ces fichiers restent caches, mais PHP peut quand meme les utiliser.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` sert a "deballer" un tableau : chaque element devient un argument separe de la fonction. Par exemple, si le tableau contient [3], $action(...[3]) revient a ecrire action_detail(3).

> Les deux erreurs ne veulent pas dire la meme chose. 404 veut dire que l'adresse n'existe pas, comme /n-importe-quoi. 405 veut dire que l'adresse existe, mais pas avec cette methode, par exemple GET /prets/3/retour alors que la route accepte seulement POST. Donc, on peut facilement corriger la requete.

> preg_match renvoie toujours du texte, donc on recoit '3' et pas 3. En faisant la conversion, on l'ecrit une seule fois au lieu de la repeter dans chaque action. Les actions recoivent directement un entier.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul : public/index.php. Le serveur a public/ comme racine, donc les fichiers de src/, templates/ et data/ et init.php, ne sont pas accessibles par une adresse.

>- les `require_once` de `db.php` et `helpers.php`, qui sont maintenant dans `public/index.php` ;
>- l'inclusion de `header.php` et `footer.php` et la balise `<main>`, qui sont maintenant dans `templates/layout.php` ;
>- la variable `$activePage` pour le menu, remplacee par `chemin_courant()` dans le layout.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : On doit mettre les fichiers de configuration, les mots de passe et les bases de donnees en dehors du dossier public. Le navigateur ne doit jamais pouvoir y acceder par une adresse. Seul le code PHP les lit, directement sur le disque.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil avec le menu | Oui |
| `GET /equipements/` | 200, liste des equipements | Oui |
| `GET /equipements/3?q=x` | 200, fiche de l'equipement 3 | Oui |
| `GET /equipements/999` | 404, L'equipement n'existe pas | Oui |
| `GET /equipements/abc` | 404, Page introuvable | Oui |
| `POST /equipements` | 405, Methode non autorisee pour cette adresse | Oui |
| `GET /prets/3/retour` | 405, Methode non autorisee pour cette adresse | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 303, redirection vers la fiche de l'equipement, date de retour inchangee | Oui |
| `GET /index.php` | 404, Page introuvable | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : Le navigateur telecharge toute la base de donnees, sans mot de passe et sans passer par index.php.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois adresses. Ces fichiers existent sur le disque, mais ils sont en dehors de public/, donc le serveur ne les trouve pas.
- **Explication du risque** : si la base est dans public/, n'importe qui peut la telecharger en devinant son nom.
- **Règle d'architecture retenue** : on met dans public/ seulement ce que le navigateur doit pouvoir demander, c'est-a-dire index.php et les fichiers CSS, JavaScript et images.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10min a lire la doc mais je n'ai pas bien compris
- **Prompt envoyé** : Je n'ai pas bien compris ce `$action(...array_map('intval', $trouve));`. Explique-moi. Comment php peut appeler un string en tant qu'une fonction?
- **Réponse retenue (résumé)** : `$action` contient le nom d'une fonction et PHP a une regle speciale : quand il voit une variable suivie de parentheses, il lit le texte qu'elle contient et cherche une fonction qui porte ce nom, par exemple `action_detail`.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : validee par la documentation officielle de php
- **Apprentissage (une phrase, avec vos mots)** : On peut mettre le nom d'une fonction dans une variable, puis appeler la fonction avec cette variable.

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
| Warning: Constant RACINE already defined | config.php est charge deux fois : par index.php, puis par src/db.php ligne 2 avec require | Remplacer require par require_once | Toujours utiliser require_once pour les fichiers qui declarent des constantes ou des fonctions |
| Fatal error: Uncaught Error: Call to undefined function classe_etat() in templates/liste.php:38 (et templates/detail.php:7) | La fonction s'appelait `class_etat` dans `src/helpers.php`, mais les gabarits appellent `classe_etat` | Renommer la fonction en `classe_etat` dans `src/helpers.php` | lire le message d'erreur dans le terminal |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
