# Journal de la séance 2 — PHP et SQLite

| Information | Valeur |
| --- | --- |
| **Numéro ETU** | ETU003152 |
| Nom et prénom | RAKOTOMALALA Fanantenana Andriamahasetra |
| Date | |
| Durée réelle | |
| Dépôt public | [fanateka14/master-project](https://github.com/fanateka14/master-project) |
| Chemin du journal | `journal/seance-02/journal-seance-02.md` |
| Dernier commit | |
| Système et version de PHP | |

## 1. Avant de commencer

Remplacer une case ☐ par ☒ par ligne, de 1 (jamais fait) à 4 (je pourrais l’enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| --- | :---: | :---: | :---: | :---: |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d’un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| --- | --- | --- | --- | --- |
| | Mise en place | | | |
| | 1. Base SQLite | | | |
| | 2. Liste | | | |
| | 3. Formulaire | | | |
| | 4. Fiche détail | | | |
| | 5. Factorisation | | | |
| | 6. Sécurité | | | |
| | 7. Défi | | | |

### Questions du TP

**Partie 1** — Que se passe-t-il au premier lancement de `php init.php`, puis au second ? Pourquoi ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi exclure le fichier SQLite du dépôt ?

> …

**Partie 2** — Quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi écrire `(int)` devant `$eq['id']` ?

> …

**Partie 3** — Que se passe-t-il quand on actualise la page après un enregistrement réussi ? Que se passerait-il sans redirection ?

> …

**Partie 5** — Combien de lignes identiques y avait-il avant la factorisation ? Quelle différence entre `include` et `require` ? Pourquoi le partage de variables entre fichiers peut-il être fragile ?

> …

**Partie 6** — Une requête préparée suffit-elle pour protéger l’application ? Est-elle interchangeable avec l’échappement HTML ?

> …

## 3. Tests du formulaire

| Test | Résultat observé | Conforme au cahier des charges ? |
| --- | --- | --- |
| Formulaire vide | | |
| E-mail invalide | | |
| Retour prévu avant la sortie | | |
| Prêt valide et changement d’état du matériel | | |
| Actualisation avec F5 après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

## 4. Expériences de sécurité

### A. Injection SQL

- Ligne de code initiale avec concaténation —
- Recherche normale, valeur et résultat —
- Essai du sujet, requête obtenue, résultat affiché et explication —
- Ligne de code corrigée —
- Résultat après correction —

### B. Faille XSS

- Ligne de code initiale sans échappement —
- Valeur enregistrée —
- Comportement observé dans la page —
- Explication —
- Correction et résultat —

## 5. Journal IA

### Échange 1 — Mise en place

- Essai personnel avant la demande, durée et résultat —
- Prompt envoyé — « faisons maitenant seance 2, guide moi pas à pas et donne exactement ce que je dois faire »
- Proposition reçue — Copie des pages de la séance 1, adaptation des liens, transcription des exercices à trous et du journal, guide de travail sous Windows.
- Éléments retenus —
- Éléments écartés ou modifiés et raisons —
- Vérification effectuée —
- Apprentissage avec mes mots —

### Échange 2 — Bloc à dupliquer si nécessaire

- Partie et niveau —
- Essai personnel avant la demande, durée et résultat —
- Prompt envoyé —
- Réponse retenue —
- Réponse rejetée ou modifiée et raison —
- Vérification effectuée —
- Apprentissage avec mes mots —

## 6. Erreurs et corrections

| Message PHP ou SQL exact, fichier et ligne | Cause trouvée | Correction | Comment l’éviter |
| --- | --- | --- | --- |
| | | | |

## 7. Défi de niveau 3

- Défi choisi (A, B, C ou D) —
- Démarche et justification des choix —
- Résultat et [captures](captures/) —
- Limites constatées —

## 8. Auto-évaluation finale, de mémoire et sans IA

1. Quelle différence entre GET et POST ? Donner un usage de chacun dans l’application.

   > …

2. Pourquoi préférer une requête préparée à une concaténation ?

   > …

3. À quoi sert `htmlspecialchars` ? Quelle faille cette fonction aide-t-elle à prévenir ?

   > …

4. Pourquoi rediriger après un POST réussi ?

   > …

5. Quelle différence entre `include` et `require` ?

   > …

6. Quels sont les deux défauts de l’organisation actuelle avec un fichier par page ?

   > …

## 9. Bilan

- Une notion maintenant claire —
- Une notion encore floue —
- Une ligne que je ne saurais pas expliquer (fichier et ligne) —
- Part du travail assistée par l’IA, estimation en % —
- Question à poser au début de la séance 3 —

### Trois répétitions ou défauts à examiner en séance 3

1. …
2. …
3. …

### Niveau perçu en fin de séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | :---: | :---: | :---: | :---: |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d’un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur.
- [x] Numéro ETU indiqué en tête du journal.
- [ ] Le journal est complet et publié dans `journal/seance-02/`.
- [ ] Les captures sont dans `journal/seance-02/captures/`.
- [ ] Les sources sont dans `seance-02/`, sans base SQLite versionnée, et les commits sont poussés.
- [ ] La liste, le formulaire et la fiche détail fonctionnent.
- [ ] Les requêtes utilisent des paramètres pour les données fournies par l’utilisateur et les textes affichés sont échappés.
- [ ] Le prêt et le changement d’état sont enregistrés ensemble. Les erreurs conservent la saisie.
- [ ] L’en-tête et le pied de page sont partagés dans `inc/`.
- [ ] Les deux expériences et leurs corrections sont décrites dans le journal.
- [ ] Le tag `seance-02` est créé, poussé et visible sur GitHub.
