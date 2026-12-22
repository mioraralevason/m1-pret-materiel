# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002528 |
| **Nom et prénom** | RALEVASON Miora |
| **Date** | 21/12/2026 |
| **Durée réelle** | 2 h 20 |
| **Dépôt public** | https://github.com/mioraralevason/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 21/12/2026 20:37:29 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☒ | ☐ | ☐ | ☐ |
| Tests responsive | ☒ | ☐ | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 18:59 – 19:16 | 1 | Trous complétés (`lang="fr"`, `charset="UTF-8"`, `<header>`, `<nav>`, `<main>`, `<footer>`, `href="detail.html"`), 3 équipements ajoutés (un « Prêté », un « En panne »). | Ma 1re version utilisait des `<div>` à la place de `<nav>` et `<main>`, et un `<h3>` comme titre principal. | Retour aux balises sémantiques du squelette ; un seul `<h1>` par page. |
| 19:16 – 19:26 | 2 | Attributs complétés (`name="emprunteur"`, `type="email"`, `type="date"`, `type="submit"`), même squelette que `liste.html` (en-tête, navigation, pied de page). Validation native testée : champ vide, e-mail incorrect, clic sur un label. | La 1re version n'avait ni navigation ni pied de page. | Squelette de `liste.html` repris. |
| 18:59 – 19:26 | 3 | Habillage Bootstrap : `navbar navbar-expand-md`, `container my-4`, `table-striped table-hover`, `badge`, `btn-sm btn-outline-primary`, `form-control`, `form-select`, `row` + `col-md-6`, `btn-primary`, pied de page `border-top text-center text-body-secondary`. | Un `<select required>` est refusé par le validateur si sa 1re option n'a pas de valeur vide. | Option `<option value="">Choisir un équipement</option>` ajoutée. |
| 19:26 – 19:48 | 4 | Captures des 4 pages à 360, 768 et 1280 px (outils de développement, mode appareil), rangées dans `captures/`. | À 360 px, le tableau est plus large que l'écran. | `div.table-responsive` autour du tableau : le défilement horizontal reste dans le tableau, pas dans la page. |
| 19:48 – 20:02 | 5 | `detail.html` construite d'après la maquette : lien de retour, `card` avec pastille, bouton « Emprunter » vers le formulaire, historique en `list-group`. Lien « Voir » de la liste relié à cette page. | Aucune. | — |
| 20:02 – 20:17 | 6 | Défi B : charte ITU dans `css/style.css`. | Changer `--bs-primary` ne recolore pas les boutons ; texte blanc illisible sur le vert ITU. | Voir sections 4 et 5. |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `<meta name="viewport" content="width=device-width, initial-scale=1">` dit au navigateur mobile d'utiliser la largeur réelle de l'écran au lieu d'afficher une page de bureau réduite (environ 980 px). Sans elle, les points de rupture de Bootstrap (`md`, etc.) ne se déclenchent pas sur téléphone. `thead` contient la ligne d'en-tête et `tbody` les données : la structure est plus claire pour les lecteurs d'écran, le CSS peut cibler chaque partie (`table-hover` n'agit que sur `tbody`), et l'en-tête peut être répété à l'impression.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifie l'élément de façon unique dans la page : il sert au `for` du `label`, au CSS et au JavaScript. `name` est la clé envoyée avec la valeur quand le formulaire est soumis. PHP utilise `name` : le champ `name="emprunteur"` arrive dans `$_POST['emprunteur']`. Un champ sans `name` n'est pas envoyé.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : sous 768 px. La classe `navbar-expand-md` déplie le menu à partir du point de rupture `md` (768 px) ; en dessous, les liens sont cachés derrière le bouton de repli (`navbar-toggler`). Les captures le montrent : menu replié à 360 px, déplié à 768 et 1280 px.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Outil utilisé : Claude (assistant IA). Usage limité à des explications et des exemples : tout le code du projet a été écrit à la main.

### Échange n° 1

- **Partie / niveau** : partie 3, Bootstrap  
- **Essai seul avant le prompt** (durée, résultat) : `liste.html` et `formulaire.html` écrits seul, début de mise en forme Bootstrap.  
- **Prompt envoyé** : demande d'exemples de barre de navigation Bootstrap responsive et de pastilles de couleur.  
- **Réponse retenue** (résumé) : exemples de `navbar navbar-expand-md` avec `navbar-toggler`, et de `badge` avec `text-bg-success` / `text-bg-warning` / `text-bg-danger`.  
- **Réponse rejetée ou modifiée**, avec la raison : exemples adaptés à mes pages (marque, liens, états de mes équipements), pas copiés tels quels.  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : documentation Bootstrap 5.3 et test dans le navigateur.  
- **Apprentissage** (une phrase, avec vos mots) : le seuil de repli de la navbar dépend du suffixe de `navbar-expand-*`.

### Échange n° 2

- **Partie / niveau** : partie 2, formulaire  
- **Essai seul avant le prompt** : formulaire complété seul.  
- **Prompt envoyé** : demande d'explication sur l'erreur du validateur concernant le `<select required>`.  
- **Réponse retenue** : un `select` obligatoire doit commencer par une option à valeur vide, sinon il est toujours rempli et `required` ne sert à rien.  
- **Réponse rejetée ou modifiée** : —  
- **Vérification effectuée** : correction faite à la main, test de la validation native dans le navigateur.  
- **Apprentissage** : ajouter une option d'invite dès qu'on met `required` sur un `select`.

### Échange n° 3

- **Partie / niveau** : partie 6, défi B  
- **Essai seul avant le prompt** : `--bs-primary` redéfini dans `style.css`, sans effet sur les boutons.  
- **Prompt envoyé** : demande d'explication : pourquoi les boutons ne prennent pas la nouvelle couleur primaire ?  
- **Réponse retenue** : les boutons ont leurs propres variables (`--bs-btn-bg`, `--bs-btn-border-color`, etc.) qu'il faut redéfinir sur `.btn-primary` et `.btn-outline-primary`.  
- **Réponse rejetée ou modifiée** : —  
- **Vérification effectuée** : section « CSS variables » des boutons dans la documentation Bootstrap ; test dans le navigateur ; calcul du contraste des couleurs ITU.  
- **Apprentissage** : avec Bootstrap, changer une variable globale comme `--bs-primary` ne suffit pas : chaque composant a ses propres variables.

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Erreur du validateur sur le `<select required>` : la 1re option doit avoir une valeur vide. | Règle HTML : un `select` obligatoire doit commencer par une option « vide », sinon il est toujours rempli et `required` ne sert à rien. | `<option value="">Choisir un équipement</option>` en 1re position. | Ajouter une option d'invite dès qu'on met `required` sur un `select`. |
| Page sans `<nav>` ni `<main>`, titre principal en `<h3>`. | Des `<div>` utilisées à la place des balises sémantiques. | `<header>`, `<nav>`, `<main>`, `<footer>`, un seul `<h1>` par page. | Partir du squelette de la consigne. |
| Le tableau déborde de l'écran à 360 px. | 4 colonnes trop larges pour un mobile. | `<div class="table-responsive">` autour du `<table>`. | Tester à 360 px dès que la page contient un tableau. |
| Défi B : changer `--bs-primary` ne change pas la couleur des boutons. | Les boutons de Bootstrap ont leurs propres variables (`--bs-btn-bg`, etc.), calculées à la compilation. | Variables `--bs-btn-*` redéfinies sur `.btn-primary` et `.btn-outline-primary`. | Lire la section « CSS variables » de chaque composant dans la documentation. |
| Défi B : texte blanc peu lisible sur les pastilles vertes. | Blanc sur `#76B729` : contraste 2,4:1, sous le minimum WCAG de 4,5:1. | Texte noir sur `.text-bg-success` (contraste 8,6:1). | Vérifier le contraste quand on change une couleur de fond. |
| validator.w3.org répond « 503 Service Unavailable » (et validator.nu « 502 Bad Gateway »). | Service du W3C indisponible, rien à voir avec les pages. | Validation à refaire quand le service répond. | — |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, charte ITU.  
- **Démarche suivie** : à la main, dans `css/style.css`, chargé après Bootstrap : `--bs-primary` et `--bs-success` (et leurs versions `-rgb`) redéfinies sur `:root`, ainsi que les variables des liens. Les boutons `.btn-primary` et `.btn-outline-primary` ont leurs propres variables `--bs-btn-*`, redéfinies aussi. Texte des pastilles vertes passé en noir pour le contraste.  
- **Résultat** (captures dans `journal/seance-01/captures/`) : boutons et liens en bleu `#222E76`, pastilles « Disponible » en vert `#76B729`. Les captures sont prises avec la charte appliquée.  
- **Limites constatées** : il faut redéfinir les variables composant par composant ; la bordure bleue des champs au focus garde la couleur d'origine de Bootstrap. Une vraie charte passerait par la recompilation de Bootstrap avec Sass.

Défi C (Tailwind) : non réalisé, le défi B a été choisi.

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**

`<header>` : en-tête de la page (titre, logo, navigation). `<nav>` : bloc de liens de navigation principaux. `<main>` : contenu principal, unique dans la page. `<footer>` : pied de page (mentions, contact).

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**

Le lecteur d'écran annonce le texte du label quand le champ reçoit le focus, et un clic sur le label place le curseur dans le champ (zone cliquable plus grande, utile sur mobile). Le `for` du label doit valoir l'`id` du champ.

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

À 500 px (sous 768 px), la colonne prend toute la largeur : les deux dates s'empilent. À 900 px (au-dessus de 768 px), elle prend 6 colonnes sur 12, soit la moitié : les deux dates sont côte à côte.

**4\. Différence entre `container` et `container-fluid`**

`container` a une largeur maximale fixe à chaque point de rupture et reste centré, avec des marges sur les côtés sur grand écran. `container-fluid` prend toujours 100 % de la largeur.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

À spécificité égale, la règle déclarée en dernier gagne : `style.css` doit donc être chargé après Bootstrap. Si le sélecteur de Bootstrap est plus spécifique, il gagne quand même ; il faut alors un sélecteur au moins aussi spécifique, ou redéfinir les variables CSS de Bootstrap.

**6\. Intérêt et coût d'un framework CSS**

Intérêt : composants prêts (navbar, formulaires, tableaux), grille responsive, rendu cohérent entre navigateurs, résultat propre très vite. Coût : fichier plus lourd dont on n'utilise qu'une partie, HTML chargé de classes, sites qui se ressemblent, et personnalisation difficile (voir le défi B : variables à redéfinir composant par composant).

---

## 7\. Bilan

- **Une notion maintenant claire** : la grille Bootstrap (`row`, `col-md-6`) et les points de rupture : on écrit pour le mobile, et la classe `md` change la mise en page à partir de 768 px.  
- **Une notion encore floue** : la priorité entre les règles CSS (spécificité, ordre de chargement) et pourquoi certaines variables de Bootstrap ne sont pas lues par les composants.  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-01/liste.html`, ligne 12 : `data-bs-theme="dark"` sur la navbar.  
- **Part du travail assistée par l'IA** (estimation en %) : 10 % (exemples et explications ; code écrit à la main).  
- **Question à poser en début de séance 2** : pour une charte graphique complète, faut-il recompiler Bootstrap avec Sass plutôt que redéfinir les variables CSS ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé