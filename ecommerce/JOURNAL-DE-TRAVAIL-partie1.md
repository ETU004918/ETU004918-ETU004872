# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | Dsp6 |
| Date du TD | 17/12/26|
| Dépôt Git (URL) | https://... |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | |

### Membres du groupe
| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAZAFINDRAFIDY| Fetraniaina Bryan| ETU004918|bryanrzfd@gmail.com |ETU004918 |
| 2 | RAJAONARIVELO| Romain Hasina| ETU004872| fjrrromain@gmail.com| ETU004872|

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape de la partie 1 (étapes 0 à 3). Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | Fetraniaina Bryan RAZAFINDRAFIDY , RAJAONARIVELO Romain Hasina | | terminé | |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | Fetraniaina Bryan RAZAFINDRAFIDY | | **Prompt envoyé :**

```text

```



```

**Réponse de l'IA (résumé) :**

> Trois modifications : footer, bande verte et vignettes en boucle, plus la règle CSS `:nth-child(even)`.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** Aucune.
- **Vérification :** —
- **Fichier(s) et commit concernés :** `footer.php`, `home.php`, `style.css` ; commit : à renseigner
- **Explication personnelle :** *(à écrire avec tes mots)*

```

**Réponse de l'IA (résumé) :**

> Journal complété avec les étapes, les prompts, les difficultés et l'auto-évaluation.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** À relire et corriger (hash de commit, travail de Romain, explications personnelles).
- **Vérification :** Relecture du journal.
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL-partie1.md` ; commit : à renseigner
- **Explication personnelle :** *(à écrire avec tes mots)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 2 | Bryan | 0 | utilisée après modification | à renseigner |
| 3 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 4 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 5 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 6 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 7 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 8 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 9 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 10 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 11 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 12 | Bryan | 0 | utilisée après modification | à renseigner |
| 13 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 14 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 15 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 16 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 17 | Bryan | 0 | utilisée telle quelle | à renseigner |
| 18 | Bryan | 0 à 3 | utilisée telle quelle | à renseigner |
| 19 | Hasina | 1 | utilisée telle quelle | à renseigner |
| 20 | Hasina | 1 | utilisée telle quelle | à renseigner |
| 21 | Hasina | 1 | utilisée après modification | à renseigner |
| 22 | les deux | 0 et 1 | utilisée telle quelle | à renseigner |
| 23 | Hasina | 1 | utilisée telle quelle | à renseigner |
| 24 | Hasina | 1 | utilisée telle quelle | à renseigner |
| 25 | Hasina | 1 | utilisée telle quelle (à tester) | à renseigner |
| 26 | les deux | 0 et 1 | utilisée après modification | à renseigner |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 17/12/2026 | Bryan | 0 | `La commande « data » n'a pas été trouvée` | La commande `mkdir -p ...` s'était coupée sur deux lignes dans le terminal, donc `data sql` a été pris pour une commande | Relancer `mkdir -p data sql app/views/partials` sur une seule ligne | IA (Claude) |
| 17/12/2026 | Bryan | 0 | Page blanche sur `http://localhost:8000/` (titre « Accueil - Hexashop » dans l'onglet) | Les vues `home`, `header` et `footer` étaient encore vides | Remplir les vues avec le contenu découpé de `index.html` | IA (Claude) |
| 17/12/2026 | Bryan | 0 | Images absentes et CSS non appliqué (textes alternatifs affichés) | Serveur lancé avec `php -S localhost:8000 -t public public/index.php` : Flight recevait aussi les requêtes des images et du CSS | Relancer avec `php -S localhost:8000 -t public` | IA (Claude) |
| 17/12/2026 | Bryan | 0 | `404 Not Found` sur `/produits` | Aucune route `/produits` dans `public/index.php` | Ajouter les routes `/produits` et `/produit/@id:[0-9]+` | IA (Claude) |
| 17/12/2026 | Bryan | 0 | Commandes `sed` mal collées (`app/views/fts.php`, ligne coupée) | Collage multi-lignes déformé dans le terminal | Relancer les commandes une par une, vérifier avec `ls` et `grep -c` | IA (Claude) |
| 17/12/2026 | Bryan | 0 | `fatal: ni ceci ni aucun de ses répertoires parents n'est un dépôt git : .git` | `git init` n'avait jamais été exécuté (la première commande d'installation avait échoué) | `git init`, puis `git add .` et `git commit` | IA (Claude) |
| 17/12/2026 | Hasina | 1 | `require : commande introuvable` | Lignes de code PHP collées dans le terminal au lieu du fichier `public/index.php` | Mettre les `require` dans `public/index.php` | IA (Claude) |
| 17/12/2026 | Hasina | 1 | `404 Not Found` sur `/categorie/1` | La route `/categorie/@id` n'existe pas encore (prévue à l'étape 2) | À traiter à l'étape 2 | IA (Claude) |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| Fetraniaina Bryan RAZAFINDRAFIDY | | | Étape 0|
| Romain Hasina RAJAONARIVELO | | | Etape1|

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

À répondre avec tes mots, sans copier-coller.

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | | |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---
| 17/12/2026 | 11:25 | 11:40 | Romain Hasina RAJAONARIVELO | 1 | Écriture de `sql/schema.sql` (tables `categorie` et `produit` avec données), création de `data/shop.db`, modèle `liste_categories()`, `page()` qui passe `$categories`, menu du header en boucle `foreach` | `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php`, `app/models/produit.php`, `public/index.php`, `app/views/partials/header.php` | à renseigner | partiel |

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | Le CSS n'est pas encore transformé en classes : une grande partie des styles reste en ligne dans les vues (autorisé par le sujet à ce stade). Premier commit à faire après `git init`. |
| 1 | partiel | Base SQLite et menu dynamique faits. Footer, bande verte et vignettes de l'accueil en boucle à tester ; test de la 4e catégorie « Accessoires » à faire ; commit à faire. |
| 2 | non | Modèles produits, routes `/produits` et `/categorie/@id`, vue en boucle, nouveautés de l'accueil. |
| 3 | non | Fiche produit dynamique, produits similaires, `Flight::notFound()`, prix du script de quantité. |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)
- [ ] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été suppriméesen cours (base et menu faits ; footer, bande verte et vignettes à vérifier) | |
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | | | à faire | |
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires | | | à faire | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail. (Les heures sont relevées sur les captures d'écran de la séance : à ajuster si besoin.)

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 17/12/2026 | 09:41 | 11:18 | Fetraniaina Bryan RAZAFINDRAFIDY | 0 | Installation de FlightPHP (`composer require flightphp/core`, v3.19.5), création de l'arborescence, copie des 19 images, `public/index.php` avec fonction `page()`, layout, découpage de `index.html` en header, contenu et footer, premier `style.css`, correction des chemins en `/assets/...`, vues statiques `produits.php` et `fiche.php` avec leurs routes | `public/index.php`, `app/views/layout.php`, `app/views/home.php`, `app/views/produits.php`, `app/views/fiche.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `public/assets/css/style.css` | à renseigner (git init oublié, premier commit à refaire) | OK |
| 17/12/2026 | 11:25 | 11:40 | Romain Hasina RAJAONARIVELO | 1 | Écriture de `sql/schema.sql` (tables `categorie` et `produit` avec données), création de `data/shop.db`, modèle `liste_categories()`, `page()` qui passe `$categories`, menu du header en boucle `foreach` | `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php`, `app/models/produit.php`, `public/index.php`, `app/views/partials/header.php` | à renseigner | partiel |
| | | |  | | | | | |

---

## 4. Journal des prompts (usage d'une IA)


### Prompt n° 1

- **Date et heure :**
- **Auteur :** 
- **Outil et modèle :** 
- **Étape concernée :** 
- **Objectif visé :** 

**Prompt envoyé :**

```text
tu peux m'expliquer le sujet (PDF du sujet joint)
```

**Réponse de l'IA (résumé) :**

> Résumé du sujet : transformer le template statique en boutique FlightPHP + SQLite, 4 étapes (0 à 3), barème sur 15, règles Git et journal.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** Aucune modification : sert de plan de travail.
- **Vérification :** Relecture du PDF du sujet pour confirmer les étapes et le barème.
- **Fichier(s) et commit concernés :** — ; commit : à renseigner
- **Explication personnelle :** *(à écrire avec tes mots)*

### Prompt n° 2

- **Date et heure :** 
- **Auteur :** 
- **Outil et modèle :**
- **Étape concernée :** 
- **Objectif visé :** 


