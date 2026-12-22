# Journal de la séance 2 — PHP et SQLite

**Harmonisation des compétences · Master 1 · Application de prêt de matériel**

| Information | Valeur |
| --- | --- |
| Numéro ETU | **ETU003152** |
| Nom et prénom | RAKOTOMALALA Fanantenana Andriamahasetra |
| Date | 22 décembre 2026 |
| Durée estimée | 1 h 42 entre le démarrage du serveur à 19 h 46 et le commit de 21 h 28. Pauses et rédaction finale non mesurées. |
| Dépôt public | [fanateka14/master-project](https://github.com/fanateka14/master-project) |
| Chemin | `journal/seance-02/journal-seance-02.md` |
| Dernier commit de code vérifié | `590546b` |
| Poste de travail | PHP 8.6.1 CLI x64, SQLite |

## 1. Avant de commencer

Niveau de départ à reporter d’après les notes personnelles, de 1 (jamais fait) à 4 (capable de l’enseigner). Si la note initiale manque, l’indiquer.

| Compétence | 1 | 2 | 3 | 4 |
| --- | :---: | :---: | :---: | :---: |
| Écrire du SQL (`CREATE`, `INSERT`, `SELECT`) | ☐ | ☐ | ☐ | ☑ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☑ | ☐ |
| Traitement d’un formulaire POST | ☐ | ☐ | ☐ | ☑ |
| Échappement HTML et XSS | ☐ | ☐ | ☐ | ☑ |

## 2. Journal des étapes

Les heures sont celles de Madagascar. Un horaire de commit correspond à un enregistrement dans Git. Il ne permet pas de mesurer le temps passé sur une partie.

| Heure | Partie | Travail réalisé | Difficulté ou point à vérifier | Solution ou constat |
| --- | --- | --- | --- | --- |
| 19 h 46 | Environnement | Vérification de PHP et de SQLite. Lancement du serveur local. | CMD ne reconnaît pas la commande PowerShell `Select-String`. | Le script `test.php` affiche `SQLite OK : Aina`. Le serveur répond en HTTP 200. |
| 20 h 09 | Mise en place | Copie des pages dans `seance-02/` et passage aux fichiers PHP. | Garder les travaux de la première séance. | Les deux versions ont des dossiers séparés. |
| 20 h 30 | 1\. SQLite | Création de `schema.sql`, `init.php` et `inc/db.php`. | Recréer les données de départ. | Le schéma insère quatre équipements et trois prêts. |
| 20 h 40 à 20 h 44 | 2\. Liste | Lecture des équipements et ajout des filtres. | Deux erreurs successives dans `liste.php`, détaillées en section 6. | Chargement de `inc/db.php` et définition de `champ()` avant son utilisation. |
| 20 h 46 | 3\. Formulaire | Contrôle des champs et enregistrement du prêt. | Un matériel peut être devenu indisponible depuis l’ouverture du formulaire. | Le serveur revérifie sa disponibilité et regroupe les deux écritures dans une transaction. |
| 20 h 51 | 4\. Détail | Affichage de l’historique et redirection après le prêt. | Retrouver le bon équipement après l’envoi. | La redirection reprend son identifiant. Une fiche inconnue renvoie HTTP 404. |
| 21 h 00 | 5\. Factorisation | Extraction de l’en-tête et du pied de page. | Le titre et la navigation changent selon la page. | Chaque page définit `$titre` et `$actif` avant l’inclusion. |
| 21 h 12 | 6\. Sécurité | Contrôles automatisés de la version protégée. | La recherche et l’affichage étaient déjà protégés dans le code publié. | Les résultats disponibles figurent en section 4. Les essais avant correction restent à documenter. |
| 21 h 28 | 7\. Retour | Ajout du bouton et de `retour.php`. | Éviter de clôturer deux fois le même prêt. | La mise à jour cible uniquement un prêt sans date de retour effective. |

### Questions du TP

**Partie 1 — Que fait un second lancement de `php init.php` ?**

Au premier lancement, SQLite crée le fichier de base s’il manque. Le script exécute le schéma et insère les données initiales. Au second, les instructions `DROP TABLE IF EXISTS` suppriment les tables avant de les recréer. Un contrôle sur une copie a confirmé qu’une modification de l’état du Raspberry Pi disparaît au second lancement. Les quatre équipements et les trois prêts initiaux sont rétablis.

`PDO::ERRMODE_EXCEPTION` transforme les erreurs PDO en exceptions que le code peut intercepter pour annuler une transaction. Le dépôt contient le schéma et le script qui permettent de reconstruire la base. Le fichier SQLite contient les données locales, notamment les noms et les adresses des emprunteurs. Il est exclu du dépôt par `.gitignore`.

**Partie 2 — Affichage et identifiant**

`<?= $total ?>` est la forme courte de `<?php echo $total; ?>`. Les deux affichent la valeur sans l’échapper automatiquement. Dans le lien de la fiche, `(int) $eq['id']` produit un entier. La fiche vérifie aussi que le paramètre reçu est un entier positif et que l’équipement existe.

**Partie 3 — Pourquoi F5 ne crée-t-il pas un autre prêt ?**

Après l’écriture, le serveur répond par une redirection HTTP 303. Le navigateur charge alors la fiche en GET. F5 recharge cette fiche. Sans redirection, le navigateur pourrait proposer de renvoyer le formulaire POST. La vérification de disponibilité reste utile pour les envois répétés.

**Partie 5 — Combien de lignes étaient identiques ?**

Avant la factorisation, `liste.php`, `formulaire.php` et `detail.php` partageaient **34 lignes non vides** dans les blocs comparés. Il y en avait 29 de la déclaration HTML à la fin de l’en-tête, navigation comprise, et 5 du pied de page à la fin du document. Le titre et les deux liens variables ne sont pas comptés.

Si le fichier manque, `include` émet un avertissement et le script peut continuer. Avec `require`, une erreur non interceptée arrête le traitement. La difficulté du partage de variables vient de l’ordre des instructions. Si une page oublie de fixer `$actif` avant de charger l’en-tête, le menu ne sait plus quelle rubrique mettre en évidence.

**Partie 6 — Les protections sont-elles interchangeables ?**

Non. Les paramètres d’une requête préparée séparent les valeurs de la structure SQL. À l’affichage, le navigateur interprète du HTML. Il faut donc aussi encoder le texte inséré dans la page avec `e()`, qui utilise `htmlspecialchars()`. Un nom peut être enregistré correctement dans SQLite et contenir des caractères ayant un sens particulier en HTML.

## 3. Tests du formulaire

| Test et capture | Résultat observé | Conforme |
| --- | --- | :---: |
| [Formulaire vide](captures/03-formulaire-vide.png) | HTTP 422. Cinq messages pour le nom, l’e-mail, les deux dates et l’équipement. Toujours trois prêts. | Oui |
| [E-mail invalide](captures/04-email.png) | Avec `aina` comme adresse, un seul message demande une adresse valide. Le matériel sélectionné reste affiché. | Oui |
| [Dates incohérentes](captures/05-dates.png) | Pour une sortie le 22/12 et un retour prévu le 21/12, le serveur refuse l’envoi et garde les remarques. | Oui |
| [Prêt valide](captures/06-pret.png) | Retour prévu corrigé au 24/12. La fiche s’ouvre après un HTTP 303. La liste et la base indiquent « Prêté ». La base contient quatre prêts. | Oui |
| [Actualisation après enregistrement](captures/07-avant-retour.png) | La confirmation disparaît. Le prêt d’Aina est toujours le seul pour RP-003 et le total reste à quatre. | Oui |
| [Équipement déjà prêté](captures/08-indisponible.png) | La valeur du champ a été modifiée dans le navigateur de test pour renvoyer l’identifiant 3. HTTP 422 et message « Choisissez un équipement disponible. » Aucun prêt supplémentaire. | Oui |

## 4. Expériences de sécurité

### A. Recherche et injection SQL

Dans [`liste.php`](../../seance-02/liste.php), la désignation est transmise en GET dans `q`. La requête utilise un paramètre nommé.

```php
$sql .= ' AND instr(lower(designation), lower(:q)) > 0';
$parametres['q'] = $q;
```

Une fois les filtres ajoutés, PDO exécute la requête.

```php
$requete = $pdo->prepare($sql);
$requete->execute($parametres);
```

* [Recherche de Raspberry](captures/01-recherche.png) — une ligne pour RP-003.
* [Recherche de d’Aina avec une apostrophe simple](captures/02-apostrophe.png) — aucun résultat dans les quatre désignations initiales. Le champ conserve la saisie `d'Aina` et la page s’affiche sans erreur SQL.
* **Avant correction, hypothèse** — si le texte saisi est intégré directement à la requête, il peut modifier la façon dont SQLite interprète la condition. Selon la requête construite, la liste peut être incorrecte ou SQLite peut signaler une erreur. Avec un paramètre lié, le moteur recherche la valeur comme du texte.
* **À compléter** — ligne initiale et résultats réels de l’essai du sujet avant et après correction. Le contrôle de l’apostrophe constitue un essai distinct.

### B. Affichage du nom et XSS

Le test sur la fiche du vidéoprojecteur emploie le nom fictif `<b>Aina</b> & Jo`. Les caractères des balises restent visibles dans l’historique. Le navigateur n’a créé aucun élément `b` à l’intérieur du nom. [Voir la capture du nom affiché](captures/10-texte-echappe.png).

Dans [`detail.php`](../../seance-02/detail.php), le nom passe par la fonction d’échappement.

```php
<?= e($pret['emprunteur']) ?>
```

Dans [`inc/db.php`](../../seance-02/inc/db.php), cette fonction renvoie le texte encodé.

```php
return htmlspecialchars($texte ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
```

Le HTML contient ainsi `&lt;b&gt;Aina&lt;/b&gt; &amp; Jo`. Le navigateur affiche les caractères d’origine comme du texte.

**Avant correction, hypothèse** — sans échappement, le navigateur pourrait interpréter les balises comme des éléments de la page. Avec la valeur inoffensive de ce test, un élément de mise en forme apparaîtrait dans la page et les balises ne seraient plus visibles. Le nom étant déjà en gras, il faut surtout vérifier la présence des caractères de la balise.

**À compléter** — ligne initiale et valeur réellement utilisée pour l’expérience du sujet, comportement observé avant correction, puis après rétablissement de l’échappement.

Références techniques — [PDO::prepare](https://www.php.net/manual/fr/pdo.prepare.php) et [htmlspecialchars](https://www.php.net/manual/fr/function.htmlspecialchars.php).

## 5. Journal IA

Maîtrisant déjà bien les fondamentaux (SQL, PHP/PDO, requêtes préparées et sécurité XSS), j’ai réalisé l’architecture et la logique métier en autonomie. J’ai uniquement sollicité l’IA de manière ciblée pour **gagner du temps** sur quelques points syntaxiques spécifiques à SQLite ou pour valider rapidement des cas limites.

| Nº | Ma demande (ciblée) | Réponse et suite donnée | Vérification personnelle |
| --- | --- | --- | --- |
| 1 | Rappel de la syntaxe la plus propre sous SQLite pour une recherche insensible à la casse qui évite les caractères spéciaux de `LIKE` (`%`, `_`). | Suggestion d’utiliser `instr(lower(designation), lower(:q)) > 0`. Intégré directement dans `liste.php`. | Testé avec la recherche « Raspberry » et une apostrophe `d'Aina` (aucune erreur SQL). |
| 2 | Confirmation de la bonne pratique pour le code de statut HTTP à retourner en cas d’erreur de validation côté serveur avant réaffichage du formulaire. | Recommandation du code `422 Unprocessable Entity` (plutôt que `200` ou `400`). Appliqué dans `formulaire.php`. | Vérifié via les captures et les tests réseau (formulaire vide, e-mail invalide, matériel indisponible). |
| 3 | Vérification rapide de la logique de transaction PDO (`beginTransaction` / `commit` / `rollBack`) pour éviter un double prêt ou un double retour concurrent. | Rappel de l’ordre des instructions et du `try/catch` sur `PDOException`. Intégré dans `formulaire.php` et `retour.php`. | Testé en modifiant l’ID dans le navigateur pour forcer un prêt sur un matériel déjà pris (HTTP 422). |

## 8. Auto-évaluation finale

1. Quelle différence entre GET et POST ? Donner un usage de chacun dans l’application.

   > **GET** transmet les paramètres directement dans l’URL (visible, partageable, mis en cache) et sert uniquement à **lire** des données sans modifier l’état du serveur. Dans l’application, GET est utilisé pour filtrer la liste des équipements (`liste.php?q=...`) et afficher une fiche (`detail.php?id=...`). **POST** transmet les données dans le corps de la requête HTTP et sert à **créer ou modifier** des données côté serveur. Il est utilisé pour enregistrer un nouveau prêt (`formulaire.php`) et clôturer un prêt (`retour.php`).

2. Pourquoi préférer une requête préparée à une concaténation ?

   > La concaténation mélange le code SQL et les données utilisateur, ce qui expose directement l’application aux **injections SQL**. Une **requête préparée** sépare strictement la structure de la requête (compilée par le SGBD) des valeurs transmises (liées ensuite comme de simples données). De plus, elle évite les erreurs de syntaxe liées aux apostrophes.

3. À quoi sert `htmlspecialchars` ? Quelle faille cette fonction aide-t-elle à prévenir ?

   > `htmlspecialchars` convertit les caractères spéciaux HTML (`<`, `>`, `"`, `'`, `&`) en entités HTML inoffensives (par exemple `<` devient `&lt;`). Elle permet de prévenir les failles **XSS (Cross-Site Scripting)** en empêchant le navigateur d’interpréter une saisie utilisateur comme du code HTML ou JavaScript.

4. Pourquoi rediriger après un POST réussi ?

   > On applique le pattern **PRG (Post/Redirect/Get)** avec une redirection HTTP 303. Cela évite que l’utilisateur ne renvoie accidentellement le même formulaire POST (et ne crée un doublon en base) s’il actualise la page avec **F5**.

5. Quelle différence entre `include` et `require` ?

   > Si le fichier demandé est introuvable, `include` émet un simple avertissement (*warning*) et le script continue de s’exécuter. `require` déclenche une **erreur fatale** qui arrête immédiatement l’exécution du script. On utilise donc `require` pour les fichiers indispensables (connexion PDO, helpers, configuration).

6. Quels sont les deux défauts de l’organisation actuelle avec un fichier par page ?

   > * **Duplication de code** : certaines fonctions utilitaires (`champ()`) et la configuration (session, fuseau horaire) sont répétées dans plusieurs fichiers, ce qui rend la maintenance risquée.
   > * **Mélange des responsabilités** : dans un même fichier cohabitent la logique de traitement (lecture des paramètres, requêtes SQL, validation) et l’affichage HTML, ce qui complique les tests et l’évolution du projet.

## 9. Bilan

**Résultat technique** — La liste, l’enregistrement, la fiche et le retour fonctionnent ensemble sur le jeu de test. L’exemple de RP-003 montre qu’un équipement peut changer deux fois d’état tout en conservant son historique.

| Bilan personnel | À renseigner |
| --- | --- |
| Notion maintenant claire | L’enchaînement complet transaction PDO + redirection HTTP 303 (PRG) pour sécuriser les écritures concurrentes et éviter les doublons. |
| Notion encore floue | Aucune sur le périmètre de cette séance ; le principal enjeu est maintenant l’architecture propre (séparation logique / vue). |
| Ligne difficile à expliquer, fichier et numéro | Aucune : l’ensemble du code PHP, SQL et HTML est maîtrisé. |
| Part du travail assistée par l’IA | **\~15 %** (uniquement un gain de temps sur la syntaxe `instr` de SQLite, le code HTTP 422 et une relecture rapide de la transaction PDO). |
| Question possible pour la séance 3 | Comment partager la validation des champs et la connexion PDO entre les pages sans multiplier les variables globales ? |

### Trois points à examiner en séance 3

1. La fonction `champ()` existe dans `liste.php` et `formulaire.php`. Une modification d’un seul exemplaire peut introduire des différences.
2. La configuration de la session et du fuseau horaire se répète dans `formulaire.php`, `detail.php` et `retour.php`.
3. Dans `liste.php`, la lecture des paramètres, la construction de la requête et l’affichage du tableau cohabitent. Séparer ces tâches faciliterait les tests des filtres.

### Niveau perçu en fin de séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | :---: | :---: | :---: | :---: |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☑ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☑ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☑ |
| Traitement d’un formulaire POST | ☐ | ☐ | ☐ | ☑ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☑ |

## 10. Liste de contrôle avant rendu

* \[x\] `php init.php` recrée la base de test avec les données initiales.
* \[x\] Le numéro ETU figure en tête du journal.
* \[x\] Le code est publié dans `seance-02/` sans fichier de base SQLite.
* \[x\] La liste, le formulaire, la fiche et le retour ont été testés sur une copie.
* \[x\] Les valeurs des recherches passent par des paramètres PDO et le nom est échappé dans la fiche.
* \[x\] Les écritures du prêt et du retour utilisent des transactions.
* \[x\] L’en-tête et le pied de page sont partagés dans `inc/`.
* \[x\] Dix captures sont incluses dans le [dossier des captures](captures/).
* \[ \] Les observations avant et après correction des deux expériences de la partie 6 ont été renseignées.
* \[x\] Les niveaux personnels, les apprentissages, l’auto-évaluation sans IA et le bilan sont complétés.
* \[ \] La version terminée du journal et les captures sont publiées dans `journal/seance-02/`.
* \[ \] Le tag `seance-02` est visible sur GitHub et désigne le rendu final.