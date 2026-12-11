# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | gaelleGilbertine|
| ETU 1 (numéro étudiant du membre 1) | etu4144 |
| Membre 2 (user git) | sarubidy |
| ETU 2 (numéro étudiant du membre 2) | etu3993 |
| Contexte choisi (gargote, papeterie, autre) | papeterie |
| Nom du projet | Vente de materielle scolaire |
| Adresse du dépôt Git | https://github.com/sarubidy/2026-12-04-Biblio.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`
---

## Prérequis : niveau 1 validé

- [ok] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [ok] Les rôles et la protection des routes fonctionnent
- [ok] Les clients : liste, détail, création, modification et suppression avec confirmation
- [ok] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [ok] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …


---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories |`Terminé` | 08-12-2026|
| 2 | Commandes et lignes de commande | `Terminé` | 08-12-2026 |
| 3 | Tri, recherche et filtres | `Terminé` | 08-12-2026 |
| 4 | Formulaires complets | `En cours` |  |
| 5 | Suppression logique et suppression définitive | `Terminé` | 11-12-2026 |
| 6 | Tableau de bord | `Terminé` | 11-12-2026 |
| 7 | Profil et paramètres | `Terminé` | 11-12-2026 |
| 8 | Navigation et retours à l'utilisateur | `En cours` | |
| 9 | Design finalisé | `À faire` | |
| 10 | Jalon final et démonstration | `À faire` | |


---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [ok] | 08-12-2026| ETU 1 |
| Liste des produits avec leur catégorie | [ok] | 08-12-2026| ETU 1 |
| Détail d'un produit | [ok] | 08-12-2026 | ETU 1|
| Création et modification d'un produit (prix, stock, catégorie) | [ok] | 08-12-2026 | ETU 1 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [ok] | 08-12-2026| ETU 1 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

…

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [ok] | 08-12-2026 | ETU 1 |
| Création d'une commande avec plusieurs lignes | [ok] | 08-12-2026 | ETU 1 |
| Prix unitaire copié dans la ligne (`unit_price`) | [ok] | 08-12-2026 | ETU 1 |
| Total de la commande recalculé à chaque modification des lignes | [ok] | 08-12-2026 | ETU 1 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [ok] | 08-12-2026 | ETU 1 |
| Liste et détail d'une commande avec le client et les lignes | [ok] | 08-12-2026| ETU 1 |
| Un utilisateur ne modifie que ses propres commandes | [ok] | 08-12-2026 | ETU 1 |
| Annulation d'une commande par le gestionnaire | [ok] | 08-12-2026 | ETU 1 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total d'une commande est la somme des unit_price × quantite de ses lignes (commande_ligne), recalculée par recalcTotal() à chaque ajout ou suppression de ligne.
Le prix unitaire est copié depuis produit.prix au moment de la création de la ligne, ce qui fige le prix historique de la commande.
Ainsi, une modification ultérieure du prix du produit ne change pas les commandes déjà passées, et le total reste cohérent avec les lignes affichées.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Test réalisé avec le serveur PHP local, connecté avec `toky@example.com` (utilisateur, id 1) :
- GET /commandes/1 (sa propre commande) -> 200 OK ;
- GET /commandes/2` (commande de Mialy, id 2) -> 403 avec " Accès refusé : vous ne pouvez accéder qu'à vos propres commandes. " ;
- POST /commandes/2/lines et POST /commandes/2/status` (tentatives de modification) -> 403.
Contrôle inverse avec lina@example.com (gestionnaire) : GET /commandes/2 -> 200 OK, le gestionnaire accède à toutes les commandes.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [ok] | 08-12-2026 | ETU 2 |
| Recherche textuelle avec délai de déclenchement | [ok] | 08-12-2026 | ETU 2 |
| Filtres (statut, date, catégorie) | [ok] | 08-12-2026 | ETU 2 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [ok] | 08-12-2026 | ETU 2 |
| Message clair quand aucun résultat ne correspond | [ok] | 08-12-2026 | ETU 2 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

- Quand on choisit un filtre sur la page et qu'on valide, la valeur part dans l'adresse de la page 
- Le contrôleur récupère cette valeur, vérifie qu'elle est correcte (nombre valide, valeur autorisée) puis la passe au repository.
- Le repository ajoute la condition dans la requête SQL avec un paramètre préparé PDO (`WHERE ... = :cat`), puis exécute la requête et renvoie seulement les résultats correspondants.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** Testé avec 5 000 produits (base SQLite de test, même structure). Avec recherche + filtres + tri, la page renvoie le bon résultat en environ 2 ms en moyenne, donc sans ralentissement visible.

---

## Étape 4 : Formulaires complets

- [ ] Message d'erreur affiché près du champ concerné
- [ ] Saisie conservée après une erreur
- [ ] Protection contre le double envoi (bouton désactivé ou jeton)
- [ ] Validation côté serveur au moins aussi stricte que côté client
- [ ] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| … | … | … |

---

## Étape 5 : Suppression logique et suppression définitive

- [ok] Champ `deleted_at` présent sur les entités concernées
- [ok] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ok] Les listes et les recherches ignorent les lignes supprimées
- [ok] Suppression définitive réservée à l'administrateur
- [ok] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Nous avons choisi de **bloquer** la suppression définitive dès qu'une donnée est encore liée, plutôt que de laisser une cascade effacer l'historique :

- un **produit** ne peut être purgé que s'il n'apparaît dans aucune ligne de commande (`commande_ligne`) ; sinon la suppression est refusée avec un message clair ;
- une **catégorie** ne peut être purgée que si aucun produit (même supprimé logiquement) n'y est rattaché ; cela évite que la cascade `ON DELETE CASCADE` efface des produits et leurs lignes de commande ;
- un **membre** ne peut être purgé que s'il n'a aucune commande ; sinon on utilise la suppression logique, qui conserve l'historique.

La suppression « normale » (gestionnaire ou administrateur) est toujours une suppression logique : elle renseigne `deleted_at` et laisse la ligne en base. Les listes, recherches, catégories et le catalogue filtrent `deleted_at IS NULL`. L'action « Purger » est réservée à l'administrateur (contrôle serveur `requireMinRole('administrateur')`).

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ok] | 11-12-2026 | ETU 1 |
| Chiffre d'affaires | [ok] | 11-12-2026 | ETU 1 |
| Commandes en attente | [ok] | 11-12-2026 | ETU 1 |
| Choix de la période | [ok] | 11-12-2026 | ETU 1 |
| Graphique d'évolution adapté à la donnée | [ok] | 11-12-2026 | ETU 1 |
| Totaux identiques à ceux des listes | [ok] | 11-12-2026 | ETU 1 |

**Type de graphique choisi et justification :** Un **graphique en barres** (SVG généré côté serveur, sans librairie externe) : chaque barre représente le nombre de commandes d'un jour, et le survol affiche le chiffre d'affaires du jour. C'est adapté à une série temporelle courte (7 à 365 jours), lisible même sans JavaScript, et cohérent avec les totaux calculés en SQL.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
-- Évolution quotidienne des commandes sur la période choisie
SELECT date(date_commande) AS jour,
       COUNT(*) AS nb_commandes,
       COALESCE(SUM(total), 0) AS ca
FROM commande
WHERE date(date_commande) >= date('now', :offset)
GROUP BY date(date_commande)
ORDER BY jour ASC;
```

---

## Étape 7 : Profil et paramètres

- [ok] Modification du nom, des prénoms et du téléphone (l'e-mail passe par une vérification)
- [ok] Changement de mot de passe avec saisie de l'ancien
- [ok] Aucun champ « rôle » accepté dans une requête de profil
- [ok] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** Connecté avec `toky@example.com` (utilisateur, id 1), envoi d'un `POST /profil` contenant `role=administrateur` : la réponse est 200, mais la base conserve `role_id = 1` (utilisateur). Le contrôleur ne lit jamais de champ `role` et `updateProfile()` ne met à jour que nom, prénoms et téléphone ; un changement d'e-mail est stocké en attente et doit être confirmé sur la nouvelle adresse avant remplacement. Un ancien mot de passe incorrect affiche « L'ancien mot de passe est incorrect. » et un nouveau mot de passe valide est bien enregistré (haché).

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
