# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU001792 |
| **Nom et prénom** | Qin Dylan |
| **Date** | 22/12/2026 |
| **Durée réelle** | 4h |
| **Dépôt public** | https://github.com/DylanQin4/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | b9386cd30ecf51413f5df69d95b4ffc4d53a79b6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | 1 | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☒ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:45 | 1 | Squelette `liste.html` complete (8 trous), 4 equipements saisis, validation avec le validateur W3C en local | Choisir parmi les alternatives au validateur W3C (indispo temporairement depuis le 19), validator.nu aussi indispo (meme moteur) | Validateur officiel W3C (Nu Html Checker) en local : `npx vnu-jar seance-01/liste.html` |
| 21:28 | 2 | Page `formulaire.html` : 6 champs (emprunteur, e-mail, equipement, date de sortie, retour prevu, remarques), `label` lie a chaque champ avec `for` et `id`, `required` sur 4 champs, bouton d'envoi | | |
| 21:52 | 3 | Bootstrap 6 (alpha 2) ajoute par CDN dans `liste.html` et `formulaire.html`, barre de navigation avec menu mobile, tableau avec badges de couleur pour l'etat, formulaire mis en forme, 2 dates cote a cote avec la grille | Recherche des classes a utiliser dans la doc de Bootstrap | Chercher par composant dans la doc (navbar, table, badge, forms), copier l'exemple puis l'adapter |
| 22:47 | 4 | Tableau de `liste.html` mis dans une `div` avec `table-responsive` pour eviter le debordement sur mobile, 3 captures d'ecran ajoutees dans `journal/seance-01/captures/` | | |
| 23:56 | 5 | Page `detail.html` creee : lien de retour, carte de l'equipement avec badge et bouton Emprunter vers `formulaire.html`, historique des prets. Liens Voir de `liste.html` vers `detail.html`, validation W3C en local sans erreur | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : La valeur viewport pour l'attribut name d'un element meta sert indiquer au navigateur mobile quelle largeur utiliser pour afficher la page. Pour bien distinguer et mieux cibler les en-tetes et les données.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id sert a identifier un element, alors que name sert a envoyer la donnee au serveur. Donc, c'est name qui sera servi a php.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie quand l'ecran fait moins de 768 px. C'est la classe `md:navbar-expand` qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, validation HTML
- **Essai seul avant le prompt** (durée, résultat) : W3C indispo, essai de codeshack.io (passe) et de validator.nu (indispo)
- **Prompt envoyé** : « Quelle est la moteur de validation html qu'utliser W3C? et comment l'utiliser en local sur ubuntu»
- **Réponse retenue** (résumé) : codeshack pas l'outil de reference (moteur inconnu), utiliser le moteur officiel W3C (Nu Html Checker) en local `npx vnu-jar`
- **Réponse rejetée ou modifiée**, avec la raison : aucune
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : `npx vnu-jar seance-01/liste.html` lance, `index.html` sans erreur
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

aucun

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Validateur : erreur sur `<meta charset="utf8">` | Ecrit `utf8` au lieu de `utf-8` (il faut le tiret) | `<meta charset="utf-8">` | Bien ecrire `utf-8` avec le tiret, valider la page apres chaque changement |
| Reference `VP-002` presente 2 fois dans `liste.html` | Erreur de saisie | Microscopes en `VP-003`, culture cellulaire en `VP-004` | Comparer la liste avec le formulaire |
| Mauvais titre d'onglet dans `formulaire.html` | Titre copie de `liste.html` | Titre change pour la page du formulaire | Verifier le `<title>` apres un copier-coller |
| Lighthouse : "Document does not have a meta description" | Balise absente | `<meta name="description">` ajoutee dans les 3 pages | La mettre des la creation de la page |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D (audit Lighthouse)
- **Démarche suivie** : lancer l'audit sur `liste.html`, lire le rapport, enlever Google Fonts (police pas utilisee, ralentit la page), ajouter une `meta description` dans les 3 pages.
- **Résultat** (captures dans `journal/seance-01/captures/`) : Performance 99 avant, 100 apres. Apres correction : Accessibilite 95, Bonnes pratiques 96, SEO 100 (`audit-lighthouse.png`)
- **Limites constatées** : les 2 corrections concernent la vitesse et le SEO, l'accessibilite reste a 95

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header : le haut de la page (logo, titre).
nav : le menu avec les liens.
main : le contenu principal de la page.
footer : le bas de la page (copyright, contact).

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Le for du label doit avoir la meme valeur que l'id du champ. Quand on clique sur le texte, le champ est selectionne. Cela aide aussi les personnes aveugles : le lecteur d'ecran lit le nom du champ.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> A 500 px : l'ecran est trop petit, donc la colonne prend toute la largeur (100 %). Les colonnes sont l'une sous l'autre.
A 900 px : la colonne prend la moitie de la largeur (6 sur 12, donc 50 %). Deux colonnes sont cote a cote.

**4. Différence entre `container` et `container-fluid`**

> container : le contenu est centre, avec une largeur maximale. Il y a des espaces a gauche et a droite sur grand ecran.
container-fluid : le contenu prend toujours toute la largeur de l'ecran.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Si les deux selecteurs ont la meme force, le dernier fichier charge gagne. Il faut donc mettre style.css apres Bootstrap. Mais un selecteur plus precis gagne, meme s'il est charge avant.

**6. Intérêt et coût d'un framework CSS**

> Interet : on travaille plus vite, le site s'adapte au mobile et le style est le meme partout.
Cout : il faut apprendre les classes, le fichier est plus lourd et les sites se ressemblent souvent.

---

## 7. Bilan

- **Une notion maintenant claire** : responsive avec bootstrap, lighthouse
- **Une notion encore floue** : Aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Aucune
- **Part du travail assistée par l'IA** (estimation en %) : 2%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☒ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☒ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
