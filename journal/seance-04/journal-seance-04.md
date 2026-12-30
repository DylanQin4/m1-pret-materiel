# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU001792 |
| **Nom et prénom** | QIN Dylan |
| **Date** | 29/12/2026 |
| **Durée réelle** | 6h |
| **Dépôt public** | https://github.com/DylanQin4/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | Linux et 8.5 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☒ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
1. Le SQL est melange avec la logique dans actions.php.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13:00 | 1 | connexion PDO dans la classe `app/Core/Database.php`, modele `app/Models/Equipement.php` avec `trouver()`, `tous()`, `disponibles()`, `estDisponible()` et `decompte()` | Aucune | |
| 13:50 | 2 | chargeur automatique dans `app/autoload.php`, `config.php` et `routes.php` deplaces dans `config/`, gabarits deplaces dans `app/Views/`, `helpers.php` dans `app/`, `public/index.php` et `init.php` mis a jour, test de `Equipement::tous()` avec `essai.php` | Aucune | |
| 18:00 | 3 | classes `Request`, `Controller` et `Router` dans `app/Core/`, 3 controleurs dans `app/Controllers/`, modele `app/Models/Pret.php` (validation, enregistrement et retour avec transaction), filtre par etat dans `Equipement::tous()`, table des routes avec `[Classe::class, 'methode']` | 1. Garder le site fonctionnel pendant la migration : si on change toutes les routes en meme temps, on ne sait plus d'ou vient l'erreur. 2. Savoir ou mettre chaque morceau de code : par exemple, la validation va dans le modele, mais le choix du code 422 va dans le controleur | 1. Migrer une route a la fois : pendant la migration, le routeur acceptait les anciennes fonctions et les nouveaux controleurs (`is_string($action)`). 2. Se poser la question : regle de gestion (modele), affichage (vue), ou requete et reponse HTTP (controleur) ? |
| 21:00 | 4 | script `tests/modeles.php` avec une base temporaire et la fonction `verifier()`, 14 verifications sur `Equipement` et `Pret` (`valider()`, `enregistrer()`, `rendre()`), base temporaire supprimee a la fin, code de sortie non nul en cas d'echec, `DB_FILE` defini dans `config/config.php` seulement s'il n'existe pas deja | Aucune | |
| 22:45 | 5 | A : regle des 14 jours dans `Pret::valider()` avec la constante `DUREE_MAX_JOURS`, 2 tests ajoutes (14 jours accepte, 15 jours refuse), comparaison avec `formulaire.php` de la seance 2. B : audit des dependances avec 3 commandes `grep` (aucun resultat), verification des codes des routes | Aucune | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : Une methode static appartient a la classe et pas a un objet. On peut donc l'appeler directement avec le nom de la classe, sans faire new.

> Pour ouvrir la connexion une seule fois par requete HTTP. Une propriete statique est la meme pour toute la classe et garde sa valeur entre les appels, ce qui est necessaire pour une transaction.

> `self::` designe la classe elle-meme : on l'utilise pour les constantes et les elements statiques. `$this->` designe l'objet actuel : on l'utilise pour les proprietes et les methodes qui appartiennent a une instance d'un objet.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP l'appelle automatiquement quand on utilise une classe qu'il ne connait pas encore, par exemple avec Equipement::tous() ou new Router(...). Il donne a la fonction le nom complet de la classe, comme App\Models\Equipement. Le chargeur transforme ce nom en chemin et charge app/Models/Equipement.php. Ensuite, la classe est connue, donc il n'est plus appele pour elle pendant la meme requete.

> PHP ne trouve toujours pas la classe et s'arrete avec l'erreur fatale Class not found.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : Parce que le Router doit pouvoir l'appeler.

> Les regles sont ecrites a un seul endroit donc on peut reutiliser sans copier le code. On peut aussi la tester sans navigateur, dans tests/modeles.php, en lui donnant un simple tableau de valeurs. Enfin, le controleur reste court : il demande la liste des erreurs, puis il choisit de reafficher le formulaire ou d'enregistrer le pret.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les controleurs, le routeur (index.php) et l'affichage reel des vues restent impossibles a tester ainsi. Les controleurs lisent la requete avec Request, qui utilise $_GET et $_POST, affichent la page au lieu de retourner un resultat, et rediriger() appelle exit, ce qui arrete aussi le script de test. Le routeur, lui, depend du serveur web et de l'URL.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : La regle des 14 jours a demande de modifier un seul fichier de l'application : `app/Models/Pret.php`, ou j'ai ajoute une constante et une condition dans `valider()`. J'ai aussi modifie `tests/modeles.php` pour ajouter deux tests (14 jours accepte, 15 jours refuse), donc deux fichiers au total.

> En seance 2, il aurait aussi fallu modifier un seul fichier, `formulaire.php`, et la condition a ecrire serait presque la meme. L'effort pour **ecrire** la regle est donc a peu pres egal. La difference est dans le reste du travail :
>
> - **Trouver ou l'ecrire** : il faut chercher au milieu du SQL et du HTML.
> - **La verifier** : il faut remplir le formulaire a la main pour chaque cas.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 16 ecrites, 16 reussies | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucun resultat : les controleurs et les vues n'accedent pas a la base | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucun resultat : les modeles n'affichent rien | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucun resultat : seule la classe Request lit ces variables | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 200, 404 et 405 identiques, redirection 303 au lieu de 302, comme en seance 3 | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : 2 : Pret.php, tests/modeles.php
- **Même modification dans la séance 2 : fichiers concernés** : 1: formulaire.php
- **Conclusion sur la séparation des responsabilités** : separer les responsabilites demande plus de fichiers au depart, mais les modifications sont ensuite plus simples, plus sures et plus faciles a tester.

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
| Pas de message d'erreur : dans `Equipement::decompte()`, un etat sans equipement n'apparait pas dans le resultat | `GROUP BY etat` renvoie seulement les etats qui existent dans la table | Ajouter les 3 etats avec la valeur 0 grace a `array_merge` : `decompte()` donne bien 0 pour un etat sans equipement | Tester aussi le cas ou un etat n'a aucun equipement |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : Ajouter json() dans Controller, ajouter l'action api() dans EquipementController, ajouter la route GET /api/equipements dans config/routes.php et tester avec curl -i, pour voir le code HTTP et l'en-tete en plus du contenu.
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** : Les erreurs sont en HTML. POST /api/equipements donne bien un code 405, mais avec la page d'erreur du site. Un programme qui attend du JSON ne pourrait pas lire cette reponse.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Modele : il lit et modifie les donnees, et il contient les regles.
> Vue : elle affiche en HTML les donnees qu'on lui donne.
> Controleur : il lit la requete, appelle le modele, puis choisit une vue ou une redirection.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le modele ne connait ni la vue ni le controleur : il n'affiche pas de HTML et ne lit pas $_GET ou $_POST.
> La vue n'accede jamais a la base : elle utilise seulement les variables donnees par le controleur.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Il charge le fichier d'une classe la premiere fois qu'on l'utilise, donc on n'a pas besoin d'ecrire un require pour chaque classe.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> C'est plus rapide : une seule commande verifie toutes les regles, sans remplir le formulaire a la main.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une methode `static` s'appelle sur la classe, sans creer d'objet, par exemple Equipement::trouver(3). Une methode d'instance s'appelle sur un objet cree avec new et peut utiliser $this, par exemple $routeur->repartir($requete), qui utilise les routes gardees dans l'objet.

**6. Deux limites de ce MVC fait maison**

> Les modeles appellent directement Database::connexion(). Ils dependent donc toujours de cette classe.

> Il manque des outils d'authentification et de secirite comme la protection CSRF des formulaires. Il faudrait tout ecrire soi-meme.

---

## 9. Bilan

- **Une notion maintenant claire** : le chargeur automatique.
- **Une notion encore floue** : Aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Aucune
- **Part du travail assistée par l'IA** (estimation en %) : 0%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le chargeur automatique (app/autoload.php) : Composer peut le generer.
  2. La fonction verifier() et le script de tests : PHPUnit.
  3. Le routeur (app/Core/Router.php) : FastRoute ou Symfony Routing.
- **Question à poser en début de séance 5** : comment savoir s'il vaut mieux utiliser une bibliotheque ou ecrire le code soi-meme?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☒ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☐ | ☒ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
