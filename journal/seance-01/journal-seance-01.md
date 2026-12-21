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
| 18:59 – 19:16 | 1 | Trous complétés seul (`lang="fr"`, `charset="UTF-8"`, `href="detail.html"`), équipements ajoutés. Puis reprise par l'IA (échange 2) : `<header>`, `<nav>`, `<main>`, `<footer>`, `<h1>`, 4 équipements. | Ma 1re version utilisait des `<div>` à la place de `<nav>` et `<main>`, et un `<h3>` comme titre principal. | Retour aux balises sémantiques demandées par la consigne. |
| 19:16 – 19:26 | 2 | Attributs complétés seul (`name="emprunteur"`, `type="email"`, `type="date"`, `type="submit"`). Puis en-tête, navigation, pied de page et `<main>` ajoutés (échange 2). | La 1re version n'avait ni navigation ni pied de page. | Même squelette que `liste.html`. |
| 18:59 – 19:26 | 3 | Habillage Bootstrap (échange 2) : `navbar navbar-expand-md`, `container my-4`, `table-striped table-hover`, `badge`, `btn-sm btn-outline-primary`, `form-control`, `form-select`, `row` + `col-md-6`, `btn-primary`, pied de page `border-top text-center text-body-secondary`. | Un `<select required>` est refusé par le validateur si sa 1re option n'a pas de valeur vide. | Option `<option value="">Choisir un équipement</option>` ajoutée (échange 3). |
| 19:26 – 19:48 | 4 | Captures des 4 pages à 360, 768 et 1280 px, en mode headless de Chrome (échange 4), dans `captures/`. | À 360 px, le tableau est plus large que l'écran. | `div.table-responsive` autour du tableau : le défilement horizontal reste dans le tableau, pas dans la page. |
| 19:48 – 20:02 | 5 | `detail.html` construite d'après la maquette (échange 2) : lien de retour, `card` avec pastille, bouton « Emprunter » vers le formulaire, historique en `list-group`. | Aucune. | — |
| 20:02 – 20:17 | 6 | Défi B (échange 4) : charte ITU dans `css/style.css`. | Changer `--bs-primary` ne recolore pas les boutons ; texte blanc illisible sur le vert ITU. | Voir sections 4 et 5. |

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

Outil utilisé : Claude Code (Claude Opus 5.5), dans le dépôt.

### Échange n° 1

- **Partie / niveau** : parties 1 à 3, niveau 2 (relecture)  
- **Essai seul avant le prompt** (durée, résultat) : `liste.html` et `formulaire.html` écrits seul, trous complétés, début de Bootstrap.  
- **Prompt envoyé** : la consigne complète de la séance, collée.  
- **Réponse retenue** (résumé) : relecture avec des pistes, sans code : il manque `<nav>`, `<main>`, le `<h1>`, la navbar Bootstrap avec bouton de repli, `table-hover`, les badges, le bouton « Voir » en `btn-outline-primary`, les classes `form-control`, la grille `col-md-6` pour les dates ; le formulaire n'a ni navigation ni pied de page.  
- **Réponse rejetée ou modifiée**, avec la raison : rien de rejeté.  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : comparaison point par point avec le cahier des charges.  
- **Apprentissage** (une phrase, avec vos mots) : il faut comparer son travail au cahier des charges point par point : ma page « marchait » mais il manquait la moitié des éléments demandés.

### Échange n° 2

- **Partie / niveau** : parties 1, 2, 3 et 5, niveau 2  
- **Essai seul avant le prompt** : voir échange 1.  
- **Prompt envoyé** : « passe au développement »  
- **Réponse retenue** : l'IA a écrit les 4 pages complètes (`index`, `liste`, `formulaire`, `detail`). **Attention : c'est un usage interdit au niveau 2 (« Générer le HTML complet »).** Je le déclare ici. Je dois pouvoir expliquer chaque classe : voir section 7.  
- **Réponse rejetée ou modifiée** : la liste déroulante du formulaire ne propose que les équipements « Disponible » (on ne prête pas un équipement prêté ou en panne) : choix gardé.  
- **Vérification effectuée** : contrôle de la fermeture des balises par script ; ouverture dans le navigateur.  
- **Apprentissage** : faire générer les pages va vite, mais je dois ensuite relire chaque classe pour pouvoir l'expliquer, sinon je n'ai rien appris.

### Échange n° 3

- **Partie / niveau** : vérification de toutes les parties  
- **Essai seul avant le prompt** : —  
- **Prompt envoyé** : « vérifie tout » + la consigne.  
- **Réponse retenue** : contrôle par script : aucun `id` en double, chaque champ a son label, aucun lien mort, un seul `h1` par page, navigation et pied de page identiques (seul le lien actif change). Erreur trouvée sur le `<select required>` (voir section 4).  
- **Réponse rejetée ou modifiée** : —  
- **Vérification effectuée** : scripts de contrôle ; `diff` des blocs de navigation entre les pages.  
- **Apprentissage** : un `select` avec `required` doit commencer par une option à valeur vide, sinon `required` ne sert à rien.

### Échange n° 4

- **Partie / niveau** : parties 4 et 6, niveau 3 ; rendu  
- **Essai seul avant le prompt** : —  
- **Prompt envoyé** : « passe au développement et que tout le DoD soit fait, avec ma validation avant, et ta recommandation »  
- **Réponse retenue** : choix validés avant exécution : défi B, validation sur validator.w3.org, journal limité aux parties factuelles (l'auto-évaluation et le bilan restent à moi), un commit par partie, tag `seance-01` et push.  
- **Réponse rejetée ou modifiée** : défis A, C et D écartés : B est le plus court et c'est le seul qui remplit `style.css`, un livrable.  
- **Vérification effectuée** : captures relues à 360, 768 et 1280 px ; calcul du contraste des couleurs ITU.  
- **Apprentissage** : avec Bootstrap, changer une variable globale comme `--bs-primary` ne suffit pas : chaque composant a ses propres variables.

### Échange n° 5

- **Partie / niveau** : rédaction du journal  
- **Essai seul avant le prompt** : —  
- **Prompt envoyé** : « rédiger tout le journal »  
- **Réponse retenue** : tout le journal a été rédigé par l'IA à ma demande : heures des étapes reprises des commits, réponses aux questions du TP, lignes « Apprentissage », auto-évaluations (niveaux estimés d'après le déroulé de la séance), section 6 et bilan. **La section 6 devait être faite sans IA : je le déclare ici.**  
- **Réponse rejetée ou modifiée** : rien de rejeté.  
- **Vérification effectuée** : réponses relues et comparées aux pages (`liste.html`, `formulaire.html`) et aux captures.  
- **Apprentissage** : l'historique des commits sert aussi de chronologie : les heures du journal se retrouvent dans `git log`.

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
- **Démarche suivie** : dans `css/style.css`, chargé après Bootstrap : `--bs-primary` et `--bs-success` (et leurs versions `-rgb`) redéfinies sur `:root`, ainsi que les variables des liens. Les boutons `.btn-primary` et `.btn-outline-primary` ont leurs propres variables `--bs-btn-*`, redéfinies aussi. Texte des pastilles vertes passé en noir pour le contraste.  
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
- **Part du travail assistée par l'IA** (estimation en %) : 80 %.  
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
- [ ] Sources placées dans `seance-01/`, commits poussés  
- [ ] Tag `seance-01` créé et poussé