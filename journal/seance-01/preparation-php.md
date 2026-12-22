# Préparation de la séance 2 — Installation de PHP

| Information | Valeur |
| --- | --- |
| Numéro ETU | ETU003152 |
| Date des tests | 22/12/2026 |
| Système | Windows, version 10.0.26300.10251 |
| Méthode d’installation | PHP autonome sous Windows, version CLI x64 Non Thread Safe, sans XAMPP |
| Durée de l’installation | À compléter |

## Résultats des tests

### 1. Version de PHP

Commande exécutée dans l’invite de commandes Windows (CMD) avec `php -v`.

```text
PHP 8.6.1 (cli) (built: Dec 15 2026 21:34:17) (NTS Visual C++ 2026 x64)
Copyright (c) The PHP Group and Contributors
Built by The PHP Group
Zend Engine v4.6.1, Copyright (c) by Zend by Perforce
    with Zend OPcache v8.6.1, Copyright (c), by Zend by Perforce
```

### 2. Extensions

Commande adaptée à CMD

```bat
php -m | findstr /I /X "mbstring pdo_sqlite sqlite3"
```

```text
À compléter avec la sortie réelle de la commande.
```

### 3. Test de SQLite avec PDO

J’ai exécuté `php test.php` depuis le dossier `test-php`.

```text
PHP 8.6.1 fonctionne
SQLite OK : Aina
```

Le script a créé une table en mémoire, inséré le nom Aina et relu cette valeur avec PDO.

### 4. Serveur intégré

Le serveur a fonctionné. Je l’ai lancé avec `php -S localhost:8000`. La requête vers la page d’accueil a reçu le code HTTP 200. J’ai ensuite arrêté le serveur avec Ctrl + C.

```text
[Tue Dec 22 19:46:19 2026] PHP 8.6.1 Development Server (http://localhost:8000) started
[Tue Dec 22 19:46:31 2026] [::1]:58004 [200]: GET /
```

## Difficultés rencontrées

Je n'ai pas eu de difficulté

## Usage de l’IA

-J'ai utilisé la documentation google
