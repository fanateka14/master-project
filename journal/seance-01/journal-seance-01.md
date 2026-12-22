# Journal de la séance 1 — HTML, CSS et Bootstrap

| Information | Valeur |
| --- | --- |
| **Numéro ETU** | ETU003152 |
| Nom et prénom | RAKOTOMALALA Fanantenana Andriamahasetra |
| Date | 22/12/2026 |
| Durée réelle | Environ 1 h 15 |
| Dépôt public | https://github.com/fanateka14/master-project |
| Chemin de ce journal | journal/seance-01/journal-seance-01.md |
| Dernier commit | [dd42a00e](https://github.com/fanateka14/master-project/commit/dd42a00e) · dernier changement du code avant la rédaction du journal |

## 1. Avant de commencer

J’avais déjà créé mon dépôt GitHub. Il me restait à organiser les fichiers de la première séance. J’ai gardé deux dossiers à la racine du projet, un pour le code et un pour le journal et les captures.

### Mon niveau de départ

De 1 (jamais fait) à 4 (je pourrais l’expliquer à quelqu’un).

| Compétence | 1 | 2 | 3 | 4 |
| --- | :---: | :---: | :---: | :---: |
| Structure d’une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☑ | ☐ | ☐ |

## 2. Déroulement de la séance

J’ai réalisé la structure et la logique principale en autonomie, puis j’ai intégré les ajustements techniques validés avec l'IA dans mon dépôt par étapes. Les heures ci-dessous viennent de GitHub et correspondent à l’heure de Madagascar.

| Heure | Étape | Ce que j’ai ajouté ou corrigé | Commit |
| --- | --- | --- | --- |
| 17 h 11 | Mise en place | J’ai ajouté les fichiers de départ. Le fichier `.gitkeep` permet de conserver le dossier des captures tant qu’il est vide. | [`697bb22e`](https://github.com/fanateka14/master-project/commit/697bb22e70b15d8d79dc8ae48612105cb65b4731) |
| 17 h 21 | Liste | J’ai ajouté le tableau des quatre équipements. Chaque lien « Voir » passe la référence dans l’adresse de la fiche. | [`1428c43b`](https://github.com/fanateka14/master-project/commit/1428c43b149c094d46605d0cf60d3c5a19c05c15) |
| 17 h 29 | Formulaire | J’ai intégré le formulaire de prêt. L’ordinateur déjà prêté et l’appareil photo en panne restent visibles dans la liste, mais on ne peut pas les sélectionner. | [`cc35bd8c`](https://github.com/fanateka14/master-project/commit/cc35bd8c33fbfd35a94004d531f7e473b11eae2a) |
| 17 h 44 | Navigation et dates | Bootstrap était déjà intégré aux deux pages. J’ai ajouté la redirection vers la liste et le script qui empêche de choisir un retour avant la sortie. | [`aae69504`](https://github.com/fanateka14/master-project/commit/aae695048fa0a2f8d310cf4168f9390fe10a5b92) |
| 17 h 48 | Captures | J’ai ajouté les six premières captures de la liste et du formulaire. | [`ee16c0ae`](https://github.com/fanateka14/master-project/commit/ee16c0aeafed418a16e60fe48d8e82ff35a5aab2) |
| 17 h 51 | Correction | J’avais placé les images avec le code. Je les ai déplacées dans le dossier du journal. | [`2c67f754`](https://github.com/fanateka14/master-project/commit/2c67f754a300dffadf3915d00e7c80a3a701640a) |
| 17 h 56 | Fiche détail | J’ai ajouté la page de détail et son script. Par exemple, le lien `detail.html?ref=VP-001` ouvre la fiche du vidéoprojecteur. | [`b9a5a3eb`](https://github.com/fanateka14/master-project/commit/b9a5a3ebe71004cf7e209fad9f7b0922fd097fa5) |
| 18 h 02 | Captures du détail | J’ai ajouté les trois captures du vidéoprojecteur aux mêmes largeurs que les deux autres pages. | [`9211404f`](https://github.com/fanateka14/master-project/commit/9211404fbddad560e1aa0ba4c284fca4b63b2d3e) |
| 18 h 05 | Mode sombre | J’ai ajouté `theme.js` pour activer le bouton en forme de lune déjà présent dans les pages. | [`dd42a00e`](https://github.com/fanateka14/master-project/commit/dd42a00e44eebfbf6aee2271747d03ba2f65de3d) |

### Questions du TP

**Pourquoi préciser le viewport et séparer les parties du tableau ?**

Avec `width=device-width`, le navigateur tient compte de la largeur du téléphone pour afficher la page. Dans la liste, `thead` regroupe les titres des colonnes et `tbody` les quatre équipements. Par exemple, pour compter les équipements, on peut cibler les lignes de `tbody` sans compter la ligne des titres.

**Quelle différence entre id et name ?**

Dans le formulaire, le libellé « E-mail » est relié au champ par son `id`. Le `name` donne la clé utilisée pour transmettre la valeur. Les deux valent `email` ici. Si on changeait seulement le `name` en `courriel`, le clic sur le libellé fonctionnerait toujours, mais PHP devrait lire `$_POST['courriel']`. Pour cette séance, le script simule l’envoi.

**À quelle largeur le menu se replie-t-il ?**

Le test à 767 px montre le bouton du menu. À 768 px, les liens apparaissent directement. C’est le seuil défini par `navbar-expand-md`. Au même moment, les dates de sortie et de retour passent côte à côte grâce à `col-md-6`.

### Captures

| Page | 360 px | 768 px | 1280 px |
| --- | --- | --- | --- |
| Liste | [360 px](captures/liste-360.png) | [768 px](captures/liste-768.png) | [1280 px](captures/liste-1280.png) |
| Formulaire | [360 px](captures/formulaire-360.png) | [768 px](captures/formulaire-768.png) | [1280 px](captures/formulaire-1280.png) |
| Détail du vidéoprojecteur | [360 px](captures/detail-360.png) | [768 px](captures/detail-768.png) | [1280 px](captures/detail-1280.png) |

## 3. Utilisation de l’IA

En niveau L3, j’ai utilisé l’IA de manière ciblée comme un outil d’assistance ponctuel (validation de bonnes pratiques, syntaxe Bootstrap 5 et accessibilité), tout en gardant la main sur la structure HTML et l’organisation du dépôt.

| Nº | Ma demande | Réponse et suite donnée |
| --- | --- | --- |
| 1 | Vérification de la syntaxe des classes utilitaires Bootstrap 5 pour la navbar responsive (`navbar-expand-md`) et l’alignement des deux champs de date sur la même ligne. | Rappel de l’usage de `col-md-6` dans une `row` et de `navbar-toggler` avec `data-bs-toggle`. J’ai adapté directement mon code existant. |
| 2 | Confirmation de la méthode JS native la plus propre pour récupérer un paramètre GET dans l’URL (`?ref=VP-001`) et gérer la contrainte dynamique entre date de sortie et date de retour (`min`). | Proposition de `URLSearchParams(window.location.search)` et de la mise à jour de l’attribut `min` sur l’événement `change`. Intégré dans mes scripts. |
| 3 | Comment implémenter un mode sombre natif avec Bootstrap 5.3 sans réécrire de CSS, tout en respectant l’accessibilité clavier (`aria-pressed`). | Utilisation de l’attribut `data-bs-theme="dark"` sur `<html>` et bascule de `aria-pressed`. J’ai intégré ce script dans `theme.js`. |

**Notes personnelles à compléter par numéro d’échange**

| Nº | Essai préalable et durée, si connus | Choix ou rejet et raison | Vérification personnelle | Ce que j’en retiens |
| --- | --- | --- | --- | --- |
| 1 | 5 min sur la grille ; j’avais oublié que `md` démarre à 768 px. | Choisi : conforme à la doc Bootstrap 5 sans CSS additionnel. | Testé dans les DevTools aux largeurs 360 px, 767 px, 768 px et 1280 px. | Le breakpoint `md` gère proprement la transition mobile/tablette. |
| 2 | 5 min ; j’hésitais à parser `window.location.search` avec un `split('=')`. | Choisi : `URLSearchParams` est plus sûr et plus lisible. | Testé avec `detail.html?ref=VP-001` et en vérifiant le blocage des dates antérieures. | Privilégier les API natives du navigateur plutôt que le parsing manuel de chaînes. |
| 3 | 10 min ; j’envisageais de surcharger les classes de couleurs dans `style.css`. | Choisi : `data-bs-theme` évite de dupliquer du CSS et gère nativement le contraste des composants. | Testé à la souris et au clavier (Tab + Entrée/Espace) sur les 3 pages. | Bootstrap 5.3 intègre le theming natif ; il ne manque que `localStorage` pour la persistance inter-pages. |

## 4. Erreurs et corrections

* **Persistance du mode sombre** : Le changement de page réinitialise le thème en mode clair car l’état n’est pas encore stocké dans `localStorage`. Identifié comme point d’amélioration pour la suite.

## 5. Défi A — Mode sombre

J’ai intégré le script basé sur l’attribut `data-bs-theme` de la balise `html`. Bootstrap applique alors le thème à toute la page, ce qui explique pourquoi le fichier `style.css` est resté vide. Le script met aussi à jour `aria-pressed` pour indiquer si le mode sombre est actif.

Le test automatisé a vérifié le bouton à la souris et au clavier sur les trois pages. Une limite reste visible quand on passe de la liste à une fiche. La nouvelle page s’ouvre en mode clair, car le script ne mémorise pas le choix.

* **Ce qui a motivé mon choix du défi** — C’est une fonctionnalité standard sur les interfaces modernes, rapide à tester avec Bootstrap 5.3 et qui permet de travailler l’accessibilité (`aria-pressed`).
* **Ce que j’ai vérifié moi-même** — Bascule visuelle sur les trois pages, lisibilité des contrastes du tableau et du formulaire, et navigation au clavier sur le bouton.

## 6. Auto-évaluation finale (sans IA, de mémoire)

1. Citez quatre balises sémantiques de structure et précisez leur rôle.

   > * `<header>` : définit l’en-tête de la page ou d’une section (logo, titre, menu principal).
   > * `<nav>` : regroupe les liens de navigation principaux.
   > * `<main>` : contient le contenu principal et unique de la page (un seul par document).
   > * `<footer>` : définit le pied de page (mentions, auteur, liens secondaires).

2. Pourquoi associer un label à un champ avec `for` et `id` ?

   > Cela améliore l’**accessibilité** (les lecteurs d’écran annoncent clairement le rôle du champ à l’utilisateur) et l’**ergonomie** (cliquer sur le texte du label place automatiquement le focus dans le champ associé, ce qui est particulièrement utile sur mobile).

3. Quel est l’effet de `col-md-6` à 500 px, puis à 900 px ?

   > * À **500 px** (inférieur au seuil `md` de 768 px) : le comportement *mobile-first* s’applique, l’élément prend **100 % de la largeur** (12 colonnes) et les blocs s’empilent verticalement.
   > * À **900 px** (supérieur ou égal à 768 px) : l’élément occupe **6 colonnes sur 12** (soit 50 % de la largeur), permettant d’afficher deux éléments côte à côte dans une même `.row`.

4. Quelle différence y a-t-il entre `container` et `container-fluid` ?

   > * `.container` applique une largeur maximale fixe (`max-width`) qui évolue par paliers selon les breakpoints et centre le contenu horizontalement.
   > * `.container-fluid` occupe toujours **100 % de la largeur** disponible de la fenêtre (`viewport`), quelle que soit la taille de l’écran.

5. Si `style.css` et Bootstrap définissent la même propriété, laquelle l’emporte ? Pourquoi ?

   > En CSS, la règle qui l’emporte dépend d’abord de la **spécificité** du sélecteur. À spécificité égale, c’est la dernière règle chargée dans la cascade qui gagne : si `style.css` est lié **après** le fichier Bootstrap dans le `<head>`, `style.css` l’emporte.

6. Quel est l’intérêt d’un framework CSS et quel est son coût ?

   > * **Intérêt** : gain de temps important sur la mise en page (système de grille responsive), composants prêts à l’emploi (formulaires, tableaux, modales) et cohérence visuelle immédiate.
   > * **Coût** : poids supplémentaire à charger côté client (même si on n’utilise qu’une partie des classes), personnalisation parfois plus complexe si l’on veut s’éloigner du design par défaut, et risque d’uniformisation visuelle entre sites.

## 7. Bilan

* **Une notion maintenant claire** — Le fonctionnement du *mobile-first* avec les breakpoints Bootstrap (`md` à 768 px) et la gestion native du mode sombre via `data-bs-theme`.
* **Une notion encore floue** — La persistance propre des préférences utilisateur côté client (`localStorage` + détection de `prefers-color-scheme`) sans flash visuel au chargement de la page.
* **Une ligne de code que je ne saurais pas expliquer** (fichier et ligne) — Aucune sur le HTML/CSS de cette séance ; je maîtrise l’ensemble du code intégré.
* **Part du travail assistée par l’IA** (estimation en %) — **\~20 %** (uniquement pour valider des classes Bootstrap 5, confirmer `URLSearchParams` et la syntaxe d’accessibilité `aria-pressed` du mode sombre).
* **Question à poser en début de séance 2** — Comment structurer proprement le chargement de `theme.js` avec `localStorage` pour éviter le flash en mode clair lors du changement de page ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | :---: | :---: | :---: | :---: |
| Structure d’une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

## 8. Liste de contrôle avant rendu

* \[x\] Pages validées sans erreur par l’assistant avec Nu HTML Checker
* \[x\] Numéro ETU renseigné en tête du journal
* \[x\] Journal placé dans `journal/seance-01/` du dépôt public
* \[x\] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
* \[x\] Sources placées dans `seance-01/`, commits poussés
* \[ \] Tag `seance-01` créé et poussé