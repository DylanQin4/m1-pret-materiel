# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU001792 |
| **Nom et prénom** | Qin Dylan |
| **Date** | 23/12/2026 et 27/12/2026 |
| **Durée réelle** | 6h |
| **Dépôt public** | https://github.com/DylanQin4/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | feat(part7): combine search by name and status |
| **Système et version de PHP** | Linux et 8.5 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:58 | 1 | J'ai rempli les trous dans les 3 fichiers | Je ne savais pas comment trouver les infos dont j'avais besoin dans la documentation de PHP | J'ai demande a une IA de m'apprendre a chercher |
| 23:20 | 2 | Tableau de `liste.php` rempli depuis la base avec `foreach`, badge de couleur selon l'etat, message si la liste est vide | Mauvaise variable dans la boucle (`$ep` et `$eq`) | Erreurs signalees par l'IA, corrigees avec le meme nom `$eq` partout |
| 14:30 | 3 | `formulaire.php` : liste des equipements disponibles, preselection avec `?equipement=`, validation PHP, saisie conservee, enregistrement dans une transaction, redirection vers `liste.php` | `fetchColumn() on true`, dates fausses acceptees par `strtotime()`, noms avec accents refuses | Ne pas ecraser `$stmt` avec `execute()`, `DateTime::createFromFormat()`, regex avec `\p{L}` |
| 18:00 | 4 | `detail.php` : equipement lu avec `?id=`, historique des prets (plus recent en premier), erreur 404 si l'id est faux, bouton Emprunter si disponible. Redirection du formulaire vers la fiche | L'historique affichait "Aucun pret" pour un equipement prete | La condition testait l'etat de l'equipement. Tester plutot si la liste des prets est vide : `!empty($historyEmprunts)`. Erreur signalee par l'IA |
| 19:00 | 5 | En-tete, navigation et pied de page mis dans `inc/header.php` et `inc/footer.php`, utilises par les 3 pages. Titre, description et lien actif changent avec des variables | `include(/inc/header.php): Failed to open stream` : la page s'affichait sans en-tete ni style | Le `/` au debut cherche a la racine de l'ordinateur. Utiliser `__DIR__ . '/inc/header.php'`. Cause trouvee avec l'IA |
| 21:20 | 6 | Champ de recherche dans `liste.php`. Injection SQL reproduite puis corrigee avec une requete preparee. Faille XSS reproduite dans `detail.php` puis corrigee avec `e()` | Comprendre pourquoi `' OR '1'='1` affiche tous les equipements | Relire la requete obtenue : c'est `LIKE '%'` qui accepte tout, pas `'1'='1%'`. |
| 22:40 | 7 | Defi B : recherche par designation et par etat, combinables, avec une requete preparee | Verifier l'etat recu et relier plusieurs conditions dans le `WHERE` | `in_array()` et `implode(' AND ', ...)`, fonctions donnees par l'IA |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
> La premiere fois, le script cree le dossier `data/`, la base, les tables et les donnees de depart. La seconde fois, il supprime les tables et les recree : la base est remise a zero et les donnees ajoutees entre-temps sont perdues.

> `PDO::ERRMODE_EXCEPTION` fait lancer une exception a PDO des qu'une requete SQL echoue. L'erreur est donc visible tout de suite et on peut la gerer avec `try/catch`.

> Le fichier `.sqlite` n'est pas versionne car on peut le recreer avec `php init.php`. De plus, c'est un fichier binaire qui change souvent et peut contenir des donnees personnelles. On versionne plutot `schema.sql` et `init.php`.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n'y a aucune difference de resultat : <?= ... ?> est le raccourci de <?php echo ... ?>. On utilise <?= ?> pour afficher une valeur dans du HTML, car c'est plus court et plus lisible. <?php ?> sert pour le reste du code (if, foreach, etc.). Aucun des deux n'echappe le texte, donc il faut ajouter e().

> Pour convertir la valeur de l'id en nombre entier. On est ainsi sur que seul un nombre est ecrit dans l'URL

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : La page liste est rechargee, donc aucun nouveau pret n'est cree. Sans redirection le resultat ne serait pas le meme car le navigateur va essayer de renvoyer la formulaire avec une demande de confirmation. Donc on risque d'enregistrer 2 fois le meme pret.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : j'ai compte 33 lignes identiques dans les 3 pages, 27 pour le header et 6 pour le footer de page. La difference apparait quand le fichier est introuvable : include affiche un avertissement et le script continue, alors que require provoque une erreur fatale et l'arrete. 

> Le fichier `header.php` a besoin de variables creees dans une autre page, comme `$title`, mais rien ne l'indique. Si on oublie `$title`, la page s'affiche avec un avertissement et un titre vide. Si `header.php` utilise un nom de variable deja pris par la page, il remplace sa valeur sans aucune erreur. Et pour savoir quelles variables creer, il faut lire tout le code de `header.php`. Une fonction comme `afficherHeader($title)` est plus sure, car elle montre clairement ce qu'il faut lui donner.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requete preparee ne suffit pas. Elle protege la base de donnees, mais pas l'affichage de la page.

> Ils ne sont pas interchangeables car la requete preparee protege quand on envoie une valeur a la base, et e() quand on affiche une valeur dans la page.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | 5 erreurs affichees, rien n'est enregistre | Oui |
| E-mail invalide | Message "Format d'email invalide", saisie conservee | Oui |
| Retour antérieur à la sortie | Message d'erreur sur la date de retour, rien n'est enregistre | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Pret enregistre, equipement passe a "Prete", redirection vers `liste.php` | Oui |
| Actualisation (F5) après enregistrement | `liste.php` est rechargee, pas de nouveau pret | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message "L'equipement n'est pas disponible", rien n'est enregistre | Oui |


---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$equipements = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%" . $search . "%' ORDER BY reference")->fetchAll();`
- **Recherche normale** (valeur saisie et résultat) : valeur saisie: 4, et le resultat affiche l'equipement RP-003 	Raspberry Pi 4
- **Recherche `' OR '1'='1`** : requete obtenue, resultat affiche, explication : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`, resultat: tous les equipements, explication: le ' ferme le texte, donc la suite devient du SQL. Tout s'affiche a cause de LIKE '%', qui accepte toutes les designations.
- **Correction appliquée** (copiez la ligne de code) : `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');`
- **Résultat après correction** : Apres correction, l'injection ne fonctionne plus : ce que tape le visiteur est cherche comme du simple texte. La recherche `' OR '1'='1` ne renvoie plus aucun equipement.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<li><?= $emp['emprunteur'] ?> · <?= e($emp['date_sortie']) ?> → <?= e($emp['date_retour_prevue']) ?><?= $emp['date_retour_effective'] != null ? ' · Rendu le: '. e($emp['date_retour_effective']) : null ?></li>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : Une alert avec le message 'XSS' s'affiche dans la page de detail
- **Explication** : Le navigateur lit donc la balise script comme du code et non comme du texte. Le script est enregistre dans la base, donc il s'execute chaque fois que quelqu'un ouvre la page de detail. C'est une faille XSS stockee. Un attaquant pourrait l'utiliser pour voler une session ou modifier la page.
- **Correction appliquée et résultat** : J'ai ajoute la fonction `e()` autour du nom de l'emprunteur : `<?= e($emp['emprunteur']) ?>`. Cette fonction remplace les caracteres speciaux, par exemple `<` devient `&lt;`. Apres correction, l'alerte ne s'affiche plus. La page montre simplement le texte `<script>alert('XSS')</script>`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1
- **Essai seul avant le prompt** (durée, résultat) : `php init.php` lance avec des trous pas encore remplis, erreur PDO
- **Prompt envoyé** : j'ai colle le message d'erreur, sans question : `PHP Fatal error: Uncaught PDOException: could not find driver`
- **Réponse retenue** (résumé) : PHP etait bien installe, l'erreur venait du trou `___` a la place du nom du driver. Il faut mettre `sqlite:`.
- **Réponse rejetée ou modifiée**, avec la raison : aucune
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : `php init.php` relance, le fichier `data/pret.sqlite` est cree
- **Apprentissage** (une phrase, avec vos mots) : j'ai appris a lire la documentation et executer du sql avec pdo

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 2 (etapes 1 et 2 : liste des equipements et preselection)
- **Essai seul avant le prompt** : j'ai ecrit la requete, le `foreach` et le `selected`. Ca marche avec un bon id, mais pas avec un id inexistant. Duree : 15min
- **Prompt envoyé** : "Regarde ce que j'ai fait dans `formulaire.php`. Bug : quand je mets un id qui n'existe pas dans `?equipement=`, la derniere option est toujours selectionnee."
- **Réponse retenue** : le PHP est bon, aucune option n'a `selected`. C'est le navigateur qui choisit : la premiere option, ou l'ancien choix garde par Firefox apres F5. Ajouter une option vide et `required`, renommer `$equipement` en `$equipement_id`
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : j'ai teste le HTML envoye par le serveur avec les id 1, 2, 3, 99 et abc.
- **Apprentissage** : C'est ne navigateur qui choisi l'option affichee quand php ne met selected nulle part.

### Échange n° 3

- **Partie / niveau** : Partie 3, niveau 2 (validation du nom avec une regex)
- **Essai seul avant le prompt** : j'ai ecrit `preg_match("/^[a-zA-Z-' ]*$/", $emprunteur)`. Je n'avais pas teste les noms avec accents.
- **Prompt envoyé** : "Regarde les corrections que j'ai faites dans `formulaire.php`."
- **Réponse retenue** : `Hélène` est refuse, car `a-zA-Z` ne contient pas les lettres avec accent. Utiliser `\p{L}` (toutes les lettres) avec l'option `u` (texte en UTF-8)
- **Réponse rejetée ou modifiée** : le premier conseil de l'IA donnait une erreur : `preg_match(): Compilation failed: invalid range in character class at offset 8`. Dans `[\p{L}-' ]`, le tiret est lu comme un intervalle (comme `a-z`). Correction : tiret a la fin, `"/^[\p{L}' -]*$/u"`
- **Vérification effectuée** : j'ai envoye le formulaire avec `Hélène N'Diaye` : le pret est enregistre.
- **Apprentissage** : un tiret place entre deux caracteres signifie de ... à ... , donc [a-z] accepte toutes les lettres de a a z. S'il est place au debut ou a la fin, comme dans [az-], il n'a rien a relier et devient un simple tiret.

### Échange n° 4

- **Partie / niveau** : Partie 4, niveau 2 (page `detail.php`)
- **Essai seul avant le prompt** : j'ai ecrit la lecture de l'id, les 2 requetes preparees, le code 404 et l'affichage de l'historique. Duree : 30min
- **Prompt envoyé** : "Regarde ce que j'ai fait dans `detail.php`."
- **Réponse retenue** : afficher un message sur la page 404 (elle etait blanche a cause de `exit`), changer le titre selon l'equipement. Ensuite, tester `!empty($historyEmprunts)` et pas l'etat de l'equipement, et rediriger vers `detail.php`
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : J'ai teste dans mon navigateur une copie du projet avec les id 1, 2, 4, 99 et abc, puis un emprunt.
- **Apprentissage** : Eviter `exit;` pendant une page introuvable. 

### Échange n° 5

aucun usage

### Échange n° 6

- **Partie / niveau** : Partie 7, niveau 3 (defi B, recherche complete)
- **Essai seul avant le prompt** : 15min
- **Prompt envoyé** : 2 questions : "Quelle est la fonction PHP pour verifier si une valeur est dans un tableau ?" et "Quelle est la fonction PHP pour assembler les elements d'un tableau en un seul texte ?"
- **Réponse retenue** : `in_array($etat, $etats, true)` pour ignorer un etat qui n'existe pas. `implode(' AND ', $conditions)` pour relier les conditions du `WHERE`
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : j'ai teste chaque cas avec une URL differente (designation, etat, les deux, etat inexistant)
- **Apprentissage** : Le true de in_array active la comparaison stricte.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error:  Uncaught PDOException: could not find driver` | Trou `___` pas rempli | `new PDO('sqlite:' . DB_FILE)` | Remplir tous les trous manquants avant de lancer (`php init.php`), verifier les drivers installes avec `php -m` |
| Pas de message. Avec un id inexistant (`formulaire.php?equipement=99`), le dernier equipement choisi reste selectionne | Firefox garde les valeurs du formulaire apres F5. Le PHP ne met `selected` sur aucune option | Ajouter une option vide au debut : `<option value="">-- Choisir un equipement --</option>` et `required` sur le `<select>` | Tester l'URL dans un nouvel onglet et regarder le code source de la page |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : J'ai ajoute une liste deroulante pour choisir l'etat. Ensuite, j'ai construit une seule requete : chaque filtre rempli ajoute une condition, et les conditions sont reliees par AND. On peut donc chercher par designation, par etat, ou avec les deux ensemble. Les valeurs du visiteur ne sont jamais collees dans le SQL, elles passent par des ? et par execute(). Un etat qui n'existe pas dans la liste est ignore. Enfin, j'ai teste chaque cas avec une URL differente.
- **Résultat** (captures dans `journal/seance-02/captures/`) : tri par 'Prêté'
- **Limites constatées** : La recherche porte seulement sur la designation et l'etat, pas sur la reference

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET envoie les donnees dans l'URL, donc elles sont visibles. Dans l'application, la recherche utilise GET : liste.php?q=scie&etat=Disponible.

> POST envoie les donnees dans le corps de la requete, donc elles n'apparaissent pas dans l'URL. On l'utilise pour ajouter, modifier ou supprimer des donnees. Dans l'application, l'enregistrement d'un emprunt utilise POST, car il ajoute une ligne dans la base.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Avec une concatenation, le texte du visiteur est colle directement dans la requete SQL. Il peut donc modifier la requete : c'est l'injection SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> La fonction htmlspecialchars() transforme les caracteres speciaux du HTML en texte sans danger. Par exemple, < devient `&lt;`. Elle evite la faille XSS, c'est-a-dire l'injection de code JavaScript dans la page.

**4. Pourquoi rediriger après un POST réussi ?**

> Apres un POST, si on actualise la page, le navigateur renvoie le formulaire. Avec une redirection, le navigateur ouvre une nouvelle page en GET. Si on actualise cette page, on recharge seulement l'affichage et rien n'est enregistre de nouveau.

**5. Différence entre `include` et `require`**

> Avec include, PHP affiche un avertissement et la page continue. Avec require, PHP declenche une erreur fatale et la page s'arrete.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> chaque fichier melange plusieurs roles. Dans liste.php, on trouve la requete SQL, le traitement de la recherche et l'affichage HTML.

> le code se repete d'une page a l'autre. Chaque page doit refaire la connexion.

---

## 9. Bilan

- **Une notion maintenant claire** : faille par injection sql et faille xss
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le SQL, la logique et le HTML sont melanges dans le meme fichier (`liste.php`, `detail.php`, `formulaire.php`).
  2. Le tableau $couleurs est copie dans `liste.php` et `detail.php`. Si un etat change, il faut modifier les 2 fichiers.
  3. require db.php et $pdo = connecter() sont répétés dans chaque page.
- **Question à poser en début de séance 3** : Comment separer le SQL, la logique et l'affichage sans avoir trop de fichiers ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☒ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
