# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** |ETU002528  |
| **Nom et prénom** |  RALEVASON Miora|
| **Date** | 23/12/2026 |
| **Durée réelle** | 6 h 51 |
| **Dépôt public** | https://github.com/mioraralevason/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 26/12/2026 à 23:00:53 |
| **Système et version de PHP** | Ubuntu 24.04.5 LTS, PHP 8.4.28 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☒ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 15:19 - 15:48 | 1 | J'ai mis en place le dossier `seance-02` : `schema.sql` (tables `equipements` et `prets`, données de départ), `inc/db.php` (fonction `connecter()` avec `PDO::ERRMODE_EXCEPTION` et `FETCH_ASSOC`, fonction `e()` pour l'échappement), `init.php` pour créer la base, et `.gitignore` pour ne pas versionner le fichier `.sqlite`. J'ai lancé `php init.php` deux fois pour comparer. | Aucune difficulté importante. | Sans objet. |
| 15:49 - 16:29 | 2 | J'ai transformé `liste.html` en `liste.php` : récupération des équipements avec `$pdo->query(...)->fetchAll()`, boucle `foreach` pour générer les lignes du tableau, affichage échappé avec `e()`, lien « Voir » vers `detail.php?id=` avec `(int)`. J'ai remplacé les liens `.html` par `.php` dans la navigation. | La pastille de couleur dépend de l'état, et la comparaison avec « Prêté » posait problème à cause de l'accent et de la casse. | J'ai d'abord utilisé `strtolower` et `iconv(... 'ASCII//TRANSLIT//IGNORE' ...)` pour comparer sans accent. |
| 19:10 -20H10 (23 Dec 2026) + 20H - 21:04(24 Dec 2026)  | 3 | J'ai écrit le traitement du formulaire dans `formulaire.php` : même page pour l'affichage (GET) et l'envoi (POST), validation des champs (requis, e-mail avec `filter_var`, date de retour après la sortie), réaffichage des erreurs et des valeurs saisies, liste des équipements disponibles uniquement, présélection avec `?equipement=n`, insertion du prêt et passage de l'équipement à « Prêté » dans une transaction, puis redirection. | Le test `iconv` de la partie 2 était répété pour chaque état et devenait difficile à lire. | J'ai remplacé les conditions par un tableau `$couleurs_etat` qui associe chaque état à une couleur Bootstrap. |
| 21H05 - 22H10 + 18H - 18H38 (26 Dec 2026) | 4 | J'ai écrit `detail.php` : identifiant lu avec `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`, code 404 si l'identifiant est invalide ou inexistant, affichage de l'équipement et de l'historique des prêts (plus récent en premier, date de retour effective si elle existe), bouton « Emprunter » seulement si l'équipement est disponible. La redirection de `formulaire.php` mène maintenant à `detail.php?id=` de l'équipement concerné. | Dans `formulaire.php`, quand l'équipement choisi n'était pas disponible, l'erreur était ajoutée mais la transaction s'exécutait quand même : le prêt était enregistré malgré l'erreur. | J'ai placé la transaction dans un nouveau bloc `if (empty($erreurs))`, exécuté après la vérification de l'équipement. |
| 18H38 - 18H54 | 5 | J'ai compté les lignes identiques entre les pages (30 par page, 120 au total), puis créé `inc/header.php` et `inc/footer.php`. Chaque page définit `$titre` et `$page` avant `require`, ce qui permet de faire varier le titre et le lien actif sans dupliquer le fichier. Les quatre pages utilisent ces deux fichiers. | `index.php` ne chargeait pas `inc/db.php`, donc la fonction `e()` utilisée dans `header.php` n'y existait pas. | J'ai ajouté `require_once __DIR__ . '/db.php';` dans `header.php` : `require_once` évite de charger deux fois le fichier sur les pages qui l'incluent déjà. |
| 18H54 - 20H11 | 6 | Expérience A : recherche sur la désignation dans `liste.php` (`?q=`), d'abord par concaténation, test avec `' OR '1'='1`, puis correction avec une requête préparée. Expérience B : nom de l'emprunteur affiché sans `e()` dans `detail.php`, test avec `<script>alert('XSS')</script>`, puis correction. J'ai aussi passé les tests du formulaire (section 3). | Après la correction de l'expérience A, la recherche pouvait ne renvoyer aucune ligne et le tableau restait vide sans message. | J'ai ajouté une ligne « Aucun équipement trouvé. » quand `$equipements` est vide. |
| 22H35 - 22H57 | 7 | Défi D : tableau de bord sur `index.php`, nombre d'équipements par état avec une seule requête `GROUP BY etat`, affiché dans des cartes Bootstrap. | `GROUP BY` ne renvoie pas les états qui n'ont aucun équipement : leur carte aurait disparu. | J'ai parcouru la liste fixe des trois états et utilisé `?? 0` pour un état absent du résultat. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :La première exécution de `php init.php` crée la base de données, les tables et insère les données initiales. La seconde recrée les tables et réinitialise les données, car `DROP TABLE IF EXISTS` supprime les tables existantes avant leur création.

`PDO::ERRMODE_EXCEPTION` permet de déclencher une exception lorsqu'une requête SQL échoue.

Le fichier `.sqlite` n'est pas versionné car il est généré automatiquement par `init.php` et peut être recréé à partir de `schema.sql`.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :`<?= ... ?>` est une syntaxe raccourcie de `<?php echo ... ?>` qui affiche directement une valeur.

`(int)` convertit `$eq['id']` en entier pour garantir que l'identifiant utilisé dans l'URL est numérique.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :Avec la redirection, F5 recharge la page en GET sans enregistrer une deuxième fois le prêt. Sans redirection, le navigateur peut renvoyer le POST et créer un doublon.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :30 lignes étaient identiques par page, soit 120 lignes répétées au total. `include` affiche un avertissement si le fichier manque, tandis que `require` arrête l'exécution. Le partage de variables est fragile, car les fichiers inclus dépendent de variables définies ailleurs.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :Non, une requête préparée ne suffit pas à protéger toute l'application. Elle protège contre les injections SQL, tandis que l'échappement HTML protège contre les attaques XSS. Ces deux protections sont complémentaires et non interchangeables.

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | Dans le navigateur, l'attribut `required` bloque l'envoi. Envoi forcé sans ces contrôles : page réaffichée avec 5 erreurs (nom, e-mail, équipement, date de sortie, date de retour requis), rien n'est enregistré. | Oui |
| E-mail invalide | `pasunemail` : message « L'adresse e-mail n'est pas valide. », formulaire réaffiché avec les valeurs saisies conservées. | Oui |
| Retour antérieur à la sortie | Sortie 28/12, retour 26/12 : message « La date de sortie ne peut pas être postérieure à la date de retour. », rien n'est enregistré. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | RP-003 : redirection (HTTP 302) vers `detail.php?id=3`, le prêt apparaît dans l'historique et l'état passe de « Disponible » à « Prêté ». | Oui |
| Actualisation (F5) après enregistrement | F5 recharge `detail.php?id=3` en GET : aucun nouveau prêt (toujours 1 prêt pour RP-003). | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Valeur de l'option changée en `2` (PC-014, déjà prêté) : message « Cet équipement n'existe pas ou n'est plus disponible. », rien n'est enregistré. | Oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";` puis `$pdo->query($sql)`  
- **Recherche normale** (valeur saisie et résultat) : `Raspberry` → requête `SELECT * FROM equipements WHERE designation LIKE '%Raspberry%' ORDER BY reference`, une seule ligne affichée (RP-003 - Raspberry Pi 4). Tout fonctionne normalement.  
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  
  - Requête obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat affiché : les 4 équipements (CA-007, PC-014, RP-003, VP-001), alors qu'aucune désignation ne contient ce texte.
  - Explication : l'apostrophe saisie ferme la chaîne SQL, donc la suite (`OR '1'='1`) n'est plus lue comme du texte mais comme du code SQL. La condition devient `designation LIKE '%'`, vraie pour toutes les lignes. L'utilisateur peut ainsi modifier la requête exécutée par le serveur : c'est une injection SQL.  
- **Correction appliquée** (copiez la ligne de code) : `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$stmt->execute(['%' . $q . '%']);`  
- **Résultat après correction** : `Raspberry` affiche toujours RP-003. `' OR '1'='1` n'affiche plus aucun équipement (« Aucun équipement trouvé. ») : la valeur est envoyée séparément de la requête, elle est traitée comme un simple texte à chercher dans la désignation et ne peut plus modifier le SQL.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : dans `detail.php`, `<strong><?= $pret['emprunteur'] ?></strong>`  
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom de l'emprunteur d'un nouveau prêt  
- **Comportement observé dans la page** : après la redirection vers `detail.php`, une alerte JavaScript « XSS » s'affiche, et le nom de l'emprunteur n'apparaît pas dans l'historique. Dans le code source (Ctrl+U), la balise `<script>` apparaît telle quelle dans l'historique des prêts.  
- **Explication** : le nom de l'emprunteur est stocké en base puis réinséré dans la page sans transformation. Le navigateur lit donc `<script>` comme une vraie balise HTML et exécute le code. Comme la valeur est enregistrée, le script s'exécute à chaque visite de la page, pour tous les visiteurs (XSS stockée). Un attaquant pourrait voler des cookies de session ou modifier la page.  
- **Correction appliquée et résultat** : `<strong><?= e($pret['emprunteur']) ?></strong>`, où `e()` appelle `htmlspecialchars($texte, ENT_QUOTES, 'UTF-8')`. Les caractères `<`, `>`, `"` et `'` sont convertis en entités (`&lt;script&gt;`...). Après rechargement de la page, le nom s'affiche comme du texte, `<script>alert('XSS')</script>`, et aucune alerte ne s'exécute.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 4, niveau 2 (page détail et redirection).
- **Essai seul avant le prompt** : 21 h 05 – 22 h 10 (1 h 05). J'ai écrit `detail.php` seul, puis demandé une vérification du respect du cahier des charges et de la redirection de `formulaire.php`.
- **Prompt envoyé** : « vérifier toutes les demandes de cette partie », avec le cahier des charges de `detail.php`.
- **Réponse retenue** : explications sur les exigences déjà respectées, exemple de redirection vers `detail.php?id=...` et explication d'un problème de contrôle des erreurs avant l'exécution de la transaction.
- **Réponse rejetée ou modifiée**, avec la raison : aucune.
- **Vérification effectuée** : relecture du code, `php -l`, test dans le navigateur d'un prêt puis de la redirection vers la page de l'équipement.
- **Apprentissage** : il faut revérifier la liste des erreurs juste avant d'enregistrer : ajouter une erreur ne bloque rien si le code continue.

### Échange n° 2

- **Partie / niveau** : partie 5, niveau 2 (factoriser avec include).
- **Essai seul avant le prompt** : 18 h 38 – 18 h 45 (7 min). J'ai comparé les pages et identifié 30 lignes identiques par page. J'avais également réfléchi à leur regroupement dans des fichiers communs.
- **Prompt envoyé** : « Comptez les lignes identiques entre les pages », puis des questions sur le fonctionnement de `inc/header.php`, `inc/footer.php`, les variables `$titre` et `$page`, et leur utilisation.
- **Réponse retenue** : explications sur la factorisation, exemples d'utilisation de `include` et `require`, et exemples pour transmettre le titre et la page active aux fichiers inclus.
- **Réponse rejetée ou modifiée** : j'ai raccourci les commentaires d'en-tête de `header.php`, que je trouvais trop longs.
- **Vérification effectuée** : comparaison du HTML produit avant et après, titre et lien actif contrôlés sur chaque page dans le navigateur.
- **Apprentissage** : un fichier inclus voit les variables de la page qui l'inclut. Il faut donc les définir avant le `require`, sinon il peut afficher une valeur par défaut.

### Échange n° 3

- **Partie / niveau** : partie 6, expérience A (injection SQL).
- **Essai seul avant le prompt** : 18 h 54 – 19 h 10 (16 min). J'ai consulté l'énoncé et préparé les recherches à effectuer dans le navigateur. J'ai ensuite réalisé moi-même les tests avec `Raspberry`, puis `' OR '1'='1`.
- **Prompt envoyé** : « je dois vraiment faire les tests un par un », avec l'énoncé de l'expérience A, puis « oui, vas-y » pour obtenir les explications et exemples étape par étape.
- **Réponse retenue** : explication du principe de l'injection SQL, exemple de requête vulnérable par concaténation, puis exemple de correction avec `prepare`, `execute` et `LIKE ?`.
- **Réponse rejetée ou modifiée** : aucune. L'affichage temporaire de la requête a été retiré après l'expérience, comme prévu.
- **Vérification effectuée** : les deux recherches dans le navigateur avant et après la correction.
- **Apprentissage** : avec une requête préparée, la valeur saisie est envoyée à part : une apostrophe ne peut plus fermer la chaîne et modifier la requête.

### Échange n° 4

- **Partie / niveau** : partie 6, expérience B (faille XSS).
- **Essai seul avant le prompt** : 19 h 30 – 19 h 45 (15 min). J'ai consulté l'énoncé, réalisé les tests dans le navigateur et remarqué que le TP demandait d'utiliser le nom de l'emprunteur, et non les remarques.
- **Prompt envoyé** : « passe à l'expérience B : faille XSS », puis l'énoncé de l'expérience B avec « ça c'est OK ? ».
- **Réponse retenue** : explication du fonctionnement d'une faille XSS et exemple montrant pourquoi il faut retirer temporairement `e()` sur le nom de l'emprunteur, puis le remettre.
- **Réponse rejetée ou modifiée** : la première explication portait sur les remarques. J'ai demandé une adaptation au nom de l'emprunteur, comme le demande le TP.
- **Vérification effectuée** : alerte observée dans le navigateur, balise `<script>` visible avec Ctrl+U, puis après correction, nom affiché comme du texte, sans alerte.
- **Apprentissage** : la valeur dangereuse reste en base : c'est au moment de l'affichage qu'il faut l'échapper pour qu'elle s'affiche comme du texte.

### Échange n° 5

- **Partie / niveau** : partie 7, niveau 3, défi D (tableau de bord).
- **Essai seul avant le prompt** : 22 h 35 – 22 h 42 (7 min). J'ai choisi seul le défi D parmi les quatre et réfléchi aux informations à afficher sur le tableau de bord.
- **Prompt envoyé** : l'énoncé du défi D : « Sur index.php, afficher le nombre d'équipements par état à l'aide d'une seule requête de regroupement ».
- **Réponse retenue** : explication de `GROUP BY`, exemple de requête avec `COUNT(*)` et présentation de `PDO::FETCH_KEY_PAIR` pour récupérer les résultats.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : nombres affichés comparés au contenu de la base, affichage contrôlé dans le navigateur, capture `index-tableau-de-bord.png`.
- **Apprentissage** : `GROUP BY` ne renvoie que les groupes qui existent. Pour afficher un état à 0, il faut aussi prévoir la liste des états possibles.

### Échange n° 6

- **Partie / niveau** : rédaction du journal (en-tête, sections 1, 2, 3, 4, 6, 7 et 9).
- **Essai seul avant le prompt** : j'avais rempli les horaires de la section 2 et répondu aux questions du TP.
- **Prompt envoyé** : demandes d'explications et d'exemples pour remplir certaines sections du journal, notamment les tests du formulaire, le journal des étapes et les différentes rubriques.
- **Réponse retenue** : explications, propositions de formulations et exemples pour m'aider à rédiger les différentes sections. Pour certaines rubriques, l'IA a proposé plusieurs choix avec une recommandation, que j'ai examinés et validés ou corrigés.
- **Réponse rejetée ou modifiée** : j'ai écrit seul la section 8, exigée sans IA. J'ai corrigé la description de l'expérience B pour parler du nom de l'emprunteur. Pour la section 6, j'ai choisi « aucune erreur » plutôt que la proposition de l'IA. Les tests de la section 3 ont été effectués avec `curl`.
- **Vérification effectuée** : relecture du journal et vérification des informations pour qu'elles correspondent au travail réellement effectué.
- **Apprentissage** : les propositions de l'IA doivent être vérifiées et adaptées à ce que j'ai réellement fait et observé.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Aucune erreur PHP ou SQL rencontrée. | Sans objet. | Sans objet. | Sans objet. |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D, tableau de bord sur `index.php` (nombre d'équipements par état).  
- **Démarche suivie** : une seule requête de regroupement, `SELECT etat, COUNT(*) FROM equipements GROUP BY etat`, récupérée avec `fetchAll(PDO::FETCH_KEY_PAIR)` pour obtenir directement un tableau `état => nombre`. Comme `GROUP BY` ne renvoie pas les états sans équipement, la page parcourt la liste des trois états autorisés par la contrainte `CHECK` de `schema.sql` et affiche `?? 0` pour un état absent. Chaque état est affiché dans une carte Bootstrap avec le nombre et la pastille de couleur.  
- **Résultat** (captures dans `journal/seance-02/captures/`) : la page d'accueil affiche Disponible 1, Prêté 2, En panne 1, ce qui correspond au contenu de la base vérifié avec la même requête. Capture : `index-tableau-de-bord.png`.  
- **Limites constatées** : la liste des états et leurs couleurs est écrite à la fois dans `index.php` et dans `liste.php` (`$couleurs_etat`) : si un état est ajouté dans `schema.sql`, il faut modifier trois endroits. Le comptage se fait à chaque affichage de la page, ce qui ne pose pas de problème avec quelques équipements.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

GET récupère des informations (ex. : `detail.php?id=1`), tandis que POST envoie des données (ex. : formulaire de prêt).

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

Pour séparer les données du code SQL et éviter les injections SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

Elle échappe les caractères HTML spéciaux et protège contre les attaques XSS.

**4. Pourquoi rediriger après un POST réussi ?**

Pour éviter qu'une actualisation de la page enregistre plusieurs fois le même prêt.

**5. Différence entre `include` et `require`**

`include` génère un avertissement si le fichier manque, tandis que `require` arrête l'exécution.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

Chaque fichier contient le SQL, les traitements PHP et le HTML. Il est donc plus long et plus difficile à modifier.

Certaines requêtes et données doivent être répétées dans plusieurs fichiers, comme la liste des équipements ou la gestion des couleurs des états.

---

## 9\. Bilan

- **Une notion maintenant claire** : la redirection après un POST réussi. Elle renvoie le navigateur vers une page en GET, donc une actualisation (F5) ne renvoie pas le formulaire et n'enregistre pas le prêt une deuxième fois.  
- **Une notion encore floue** : les transactions, c'est-à-dire le rôle exact de `beginTransaction`, `commit` et `rollBack`, et les cas où une transaction est vraiment nécessaire.  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `index.php`, ligne 8 : `fetchAll(PDO::FETCH_KEY_PAIR)`.  
- **Part du travail assistée par l'IA** (estimation en %) : 50 %  
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. La liste des états et de leurs couleurs est écrite à la fois dans `index.php` et dans `liste.php`. 2\. Chaque page mélange les requêtes SQL, le traitement et le HTML dans un seul fichier. 3\. La liste des équipements est récupérée avec une requête presque identique dans `formulaire.php` et dans `liste.php`.  
- **Question à poser en début de séance 3** : dans quels cas une transaction est-elle indispensable, et que se passe-t-il sans elle ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [ ] Tag `seance-02` créé et poussé