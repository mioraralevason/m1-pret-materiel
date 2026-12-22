# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002528 |
| **Nom et prénom** | RALEVASON Miora |
| **Date** | 21/12/2026 |
| **Durée réelle** | 2 h 20 |
| **Dépôt public** | https://github.com/mioraralevason/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 22/12/2026 à 10:43:09 |

---

## 1\. Avant de commencer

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

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 18:59 – 19:16 | 1 | J'ai complété les éléments manquants de la page `liste.html` : langue française, encodage UTF-8, balises `header`, `nav`, `main` et `footer`, ainsi que le lien vers `detail.html`. J'ai également ajouté trois équipements, dont un avec l'état « Prêté » et un avec l'état « En panne ». | Dans ma première version, j'avais utilisé des `div` à la place des balises `nav` et `main`, et un `h3` comme titre principal. | J'ai repris les balises sémantiques adaptées et utilisé un seul `h1` pour le titre principal de la page. |
| 19:16 – 19:26 | 2 | J'ai complété les attributs du formulaire : `name="emprunteur"`, `type="email"`, `type="date"` et `type="submit"`. J'ai repris le même en-tête, la même navigation et le même pied de page que dans `liste.html`. J'ai testé la validation native avec un champ vide, une adresse e-mail incorrecte et un clic sur un label. | Ma première version du formulaire ne contenait ni navigation ni pied de page. | J'ai repris le squelette commun utilisé dans `liste.html`. |
| 18:59 – 19:26 | 3 | J'ai utilisé Bootstrap pour la navigation, le conteneur, le tableau, les pastilles d'état, les boutons et les champs du formulaire. J'ai notamment utilisé `navbar`, `navbar-expand-md`, `container`, `my-4`, `table-striped`, `table-hover`, `badge`, `btn-sm`, `btn-outline-primary`, `form-control`, `form-select`, `row`, `col-md-6` et `btn-primary`, ainsi que `border-top text-center text-body-secondary` pour le pied de page. | Le validateur refusait un `select required` dont la première option n'avait pas de valeur vide. | J'ai ajouté en première position une option avec `value=""` et le texte « Choisir un équipement ». |
| 19:26 – 19:48 | 4 | J'ai testé les quatre pages à 360 px, 768 px et 1280 px avec les outils de développement du navigateur. J'ai enregistré les captures dans le dossier `captures/`. | À 360 px, le tableau était plus large que l'écran. | J'ai placé le tableau dans une `div` avec la classe `table-responsive`. Le défilement horizontal reste ainsi limité au tableau. |
| 19:48 – 20:02 | 5 | J'ai construit `detail.html` à partir de la maquette. La page contient un lien de retour, une carte présentant l'équipement, une pastille d'état, un bouton « Emprunter » menant au formulaire et un historique des prêts avec `list-group`. J'ai également relié le lien « Voir » de la liste à cette page. | Aucune difficulté importante. | Sans objet. |
| 20:02 – 20:17 | 6 | J'ai choisi le défi B pour appliquer la charte graphique ITU dans `css/style.css`. | La modification de `--bs-primary` ne changeait pas à elle seule la couleur des boutons. Le texte blanc était également peu lisible sur le vert ITU. | J'ai redéfini les variables propres aux boutons Bootstrap et utilisé du texte noir sur les pastilles vertes pour améliorer le contraste. |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : La balise `meta viewport` indique au navigateur d'utiliser la largeur réelle de l'écran. Elle permet donc d'afficher correctement une page sur téléphone et de faire fonctionner les points de rupture du responsive. `thead` contient les titres des colonnes et `tbody` contient les lignes de données. Cette séparation rend le tableau plus clair et facilite sa mise en forme et son interprétation par les outils d'assistance.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifie un élément de manière unique dans la page. Il peut être utilisé par un label, le CSS ou JavaScript. `name` représente le nom du champ envoyé lors de la soumission du formulaire. PHP utilise l'attribut `name` pour récupérer la valeur, par exemple avec `$_POST['emprunteur']`.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Avec `navbar-expand-md`, la navigation est repliée sous le point de rupture `md`, fixé à 768 px dans Bootstrap. À partir de cette largeur, les liens sont affichés horizontalement. En dessous, ils sont accessibles avec le bouton de repli.

---

## 3\. Utilisation de l'IA

Outil utilisé : Claude.

- **Utilisation** : J'ai demandé des explications et des exemples pour la barre de navigation responsive Bootstrap et les pastilles de couleur des états des équipements. J'ai également demandé une explication sur le comportement d'un select obligatoire et sur les variables de couleur des boutons Bootstrap.  
- **Propositions retenues** : J'ai retenu l'utilisation de `navbar-expand-md` avec `navbar-toggler` pour la navigation, ainsi que les classes `badge` et `text-bg-success`, `text-bg-warning` et `text-bg-danger` pour les états. Pour le select obligatoire, j'ai retenu l'ajout d'une première option avec une valeur vide. Pour les boutons, j'ai compris qu'ils utilisent leurs propres variables CSS.  
- **Vérifications effectuées** : J'ai consulté la documentation Bootstrap 5.3 et testé les modifications dans le navigateur. J'ai également vérifié le contraste des couleurs utilisées.  
- **Apprentissages** : Le suffixe de `navbar-expand` détermine le seuil auquel la navigation se déplie. Un select obligatoire doit proposer une option vide au départ. Les boutons Bootstrap possèdent leurs propres variables de couleur, qu'il faut parfois redéfinir séparément.

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Le validateur signalait une erreur sur le `select required`. | La première option du `select` n'avait pas de valeur vide. | J'ai ajouté `<option value="">Choisir un équipement</option>` en première position. | Ajouter une option de choix vide lorsqu'un `select` est obligatoire. |
| La page ne contenait pas de `nav` ni de `main` et le titre principal était un `h3`. | J'avais utilisé des `div` à la place de certaines balises sémantiques. | J'ai utilisé `header`, `nav`, `main` et `footer`, avec un seul `h1` comme titre principal. | Commencer chaque page avec un squelette HTML sémantique. |
| Le tableau débordait de l'écran sur un téléphone de 360 px. | Les quatre colonnes du tableau nécessitaient plus de largeur que l'écran. | J'ai ajouté la classe `table-responsive` sur le conteneur du tableau. | Tester les tableaux sur petit écran dès le début. |
| La modification de `--bs-primary` ne changeait pas la couleur des boutons. | Les boutons utilisent aussi des variables CSS qui leur sont propres. | J'ai redéfini les variables `--bs-btn-*` sur les classes des boutons concernés. | Consulter les variables CSS propres à chaque composant Bootstrap. |
| Le texte blanc était difficile à lire sur les pastilles vertes. | Le contraste entre le blanc et le vert `#76B729` était insuffisant. | J'ai utilisé du texte noir sur les pastilles vertes. | Vérifier le contraste entre le texte et la couleur de fond. |
| validator.w3.org et validator.nu renvoient des erreurs de service 503 et 502. | Indisponibilité temporaire des services, et non le code des pages. | Validation faite en local avec le Nu Html Checker, le moteur de validator.w3.org : aucune erreur. | Garder une solution de validation locale. |

---

## 5\. Défi complémentaire

- **Défi choisi** : B, charte ITU.  
- **Démarche suivie** : J'ai modifié `css/style.css`, chargé après Bootstrap. J'ai redéfini la couleur primaire et la couleur de succès (`--bs-primary` et `--bs-success`) avec les couleurs de la charte ITU : bleu `#222E76` et vert `#76B729`. J'ai également adapté les variables propres aux boutons et modifié la couleur du texte des pastilles vertes pour améliorer la lisibilité.  
- **Résultat obtenu** : Les boutons et les liens utilisent le bleu `#222E76`. Les pastilles de disponibilité utilisent le vert `#76B729`. Les captures d'écran montrent le résultat avec la charte appliquée.  
- **Limites constatées** : Certaines variables doivent être redéfinies composant par composant. La bordure bleue des champs lorsqu'ils reçoivent le focus conserve la couleur initiale de Bootstrap. Pour personnaliser complètement Bootstrap, une recompilation avec Sass pourrait être nécessaire.

Défi C (Tailwind) : non réalisé, car j'ai choisi le défi B.

---

## 6\. Vérification des connaissances

**1\. Citez quatre balises sémantiques de structure de page et leur rôle.**

`header` représente l'en-tête de la page. `nav` contient les liens de navigation. `main` contient le contenu principal. `footer` représente le pied de page et peut contenir des informations complémentaires comme les mentions ou les coordonnées.

**2\. Pourquoi associer un label à un champ avec `for` et `id` ?**

L'attribut `for` du label doit correspondre à l'`id` du champ. Cette association permet aux lecteurs d'écran d'identifier le champ et permet aussi de placer le curseur dans le champ lorsqu'on clique sur son label. Elle améliore donc l'accessibilité et le confort d'utilisation.

**3\. Que produit `col-md-6` sur un écran de 500 px ? Et de 900 px ?**

À 500 px, l'écran est inférieur au point de rupture `md` de 768 px. La colonne occupe donc toute la largeur disponible. À 900 px, elle occupe 6 colonnes sur 12, soit la moitié de la largeur. Deux champs peuvent ainsi être placés côte à côte.

**4\. Quelle différence entre `container` et `container-fluid` ?**

`container` possède une largeur maximale qui varie selon les points de rupture et centre le contenu. `container-fluid` occupe toute la largeur disponible de l'écran.

**5\. Si `style.css` et Bootstrap définissent la même propriété, laquelle l'emporte ? Pourquoi ?**

À spécificité égale, la règle CSS chargée en dernier l'emporte. C'est pour cette raison que `style.css` doit être chargé après Bootstrap. Toutefois, une règle plus spécifique peut rester prioritaire.

**6\. Quel est l'intérêt d'un framework CSS, et quel est son coût ?**

Un framework CSS fournit des composants et des classes déjà préparés, facilite la création d'une interface responsive et permet de gagner du temps. En contrepartie, il peut alourdir le projet, multiplier les classes dans le HTML et rendre la personnalisation plus complexe.

---

## 7\. Bilan

- **Une notion maintenant claire** : J'ai mieux compris la grille Bootstrap, notamment l'utilisation de `row` et `col-md-6`, ainsi que les points de rupture pour adapter l'affichage aux différentes tailles d'écran.  
- **Une notion encore floue** : Je dois encore approfondir la priorité des règles CSS, la spécificité et le fonctionnement des variables utilisées par les composants Bootstrap.  
- **Une ligne de code que je dois encore mieux comprendre** : Dans `seance-01/liste.html` (ligne 12, identique dans les quatre pages), la ligne contenant `data-bs-theme="dark"` sur la barre de navigation.  
- **Part du travail assistée par l'IA** (estimation) : 10 %.  
- **Question à poser en début de séance 2** : Pour appliquer une charte graphique complète, est-il préférable de recompiler Bootstrap avec Sass plutôt que de redéfinir les variables CSS composant par composant ?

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

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé
