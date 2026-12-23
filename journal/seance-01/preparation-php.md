# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU002528 |
| **Système** (Windows, macOS, Linux et version) | Linux, Ubuntu 24.04.5 LTS |
| **Méthode d'installation** | `apt`, avec le dépôt `ppa:ondrej/php`. PHP 8.4 était déjà installé. J'ai lancé `sudo apt install php-cli php-sqlite3 php-mbstring php-xml php-curl unzip` pour compléter les paquets. |
| **Durée de l'installation** | Quelques secondes le 23/12/2026 (09:38:17 à 09:38:19 selon le journal d'`apt`), car PHP était déjà présent. |

## Résultats des tests

**Test 1, `php -v` :**

```text
PHP 8.4.28 (cli) (built: Nov 19 2026 20:03:32) (NTS)
Copyright (c) The PHP Group
Built by Ubuntu
Zend Engine v4.4.28, Copyright (c) Zend Technologies
    with Zend OPcache v8.4.28, Copyright (c), by Zend Technologies
```

**Test 2, extensions :** `php -m | grep -i -E "pdo_sqlite|sqlite3|mbstring"`

```text
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```text
PHP 8.4.28 fonctionne
SQLite OK : ETU002528
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui, sur le port 8001 (`php -S localhost:8001`).

```text
[Wed Dec 23 09:43:59 2026] PHP 8.4.28 Development Server (http://localhost:8001) started
[Wed Dec 23 09:44:05 2026] 127.0.0.1:60266 [200]: GET /
```

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| `Failed to listen on localhost:8000 (reason: Address already in use)` | Le port 8000 était déjà utilisé par un autre processus PHP. | J'ai lancé le serveur sur le port 8001. |

## Usage de l'IA

- **Utilisation pendant l'installation et les tests :** aucune. Les commandes et les quatre tests ont été exécutés manuellement.
- **Aide à la rédaction :** Claude Code a aidé à organiser les informations du terminal et à rédiger cette fiche.
- **Vérification effectuée :** les versions, extensions et résultats présentés ont été vérifiés à partir des sorties réelles du terminal.