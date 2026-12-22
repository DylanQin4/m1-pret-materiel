# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU001792 |
| **Nom et prénom** | Qin Dylan |
| **Date** | 22/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/DylanQin4/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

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

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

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

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
