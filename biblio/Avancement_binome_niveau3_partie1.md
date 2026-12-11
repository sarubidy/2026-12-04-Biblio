# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | gaelleGilbertine |
| ETU 1 (numéro étudiant du membre 1) | 4144 |
| Membre 2 (user git) | sarubidy |
| ETU 2 (numéro étudiant du membre 2) | 3993 |
| Contexte choisi (gargote, papeterie, autre) | papeterie |
| Nom du projet | Vente de materielle scolaire  |
| Adresse du dépôt Git | https://github.com/sarubidy/2026-12-04-Biblio.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [ok] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [ok] Tri, recherche et filtres fonctionnent côté serveur
- [ok] La suppression logique (`deleted_at`) fonctionne
- [ok] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [ok] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** aucun point bloquant restant.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11-12-2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11-12-2026 |
| 3 | Journal des actions sensibles | À faire | … |
| 4 | Historique des changements de statut des commandes | À faire | … |
| 5 | Tests de sécurité de la partie 1 | À faire | … |
| 6 | Jalon de la partie 1 | À faire | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [ok] | 11-12-2026 | ETU 1 |
| Jeton aléatoire stocké avec une date d'expiration | [ok] | 11-12-2026 | ETU 1 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [ok] | 11-12-2026 | ETU 1 |
| Page de saisie du nouveau mot de passe | [ok] | 11-12-2026 | ETU 1 |
| Jeton à usage unique, invalidé après emploi | [ok] | 11-12-2026 | ETU 1 |
| Message identique que le compte existe ou non | [ok] | 11-12-2026 | ETU 1 |
| Limite du nombre de demandes par adresse ou par période | [ok] | 11-12-2026 | ETU 1 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : **30 minutes**. C'est assez pour consulter ses e-mails et choisir un mot de passe, tout en limitant la durée pendant laquelle un lien volé reste utilisable. Passé ce délai, le jeton est refusé et il faut refaire une demande.
- Jeton stocké en clair ou haché, avec la raison : **haché avec SHA-256**. La base ne contient que l'empreinte du jeton ; le jeton en clair n'existe que dans le lien envoyé. Ainsi, une fuite de la base ne permet pas de réinitialiser les comptes.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : **envoi simulé**. Le lien est écrit dans `misc/password_resets.log` (dossier ignoré par Git). L'application n'a pas de serveur SMTP configuré ; ce fichier joue le rôle de boîte mail de test.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton expire pour limiter la fenêtre pendant laquelle un lien intercepté ou oublié reste dangereux.
Il ne doit servir qu'une fois car, après le changement de mot de passe, sa réutilisation permettrait à quelqu'un qui aurait encore le lien de reprendre le compte.
Lors de l'utilisation, le jeton est marqué comme utilisé (`used_at`) et tous les autres jetons actifs du membre sont invalidés.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [ok] | 11-12-2026 | ETU 1 |
| Lien de vérification envoyé à l'inscription | [ok] | 11-12-2026 | ETU 1 |
| Renvoi possible du lien | [ok] | 11-12-2026 | ETU 1 |
| Accès limité tant que l'adresse n'est pas vérifiée | [ok] | 11-12-2026 | ETU 1 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [ok] | 11-12-2026 | ETU 1 |
| Ancienne adresse conservée jusqu'à la confirmation | [ok] | 11-12-2026 | ETU 1 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

La connexion est **entièrement bloquée** tant que `email_verified_at` est vide : l'utilisateur voit un message clair et un lien pour renvoyer la vérification. Ce choix est le plus simple à sécuriser, car aucune fonction sensible (commandes, profil, administration) n'est accessible avec une adresse non prouvée. Les comptes déjà présents avant l'ajout de la fonctionnalité, ainsi que les comptes créés par un administrateur, sont marqués comme vérifiés pour ne pas être bloqués. Les jetons de vérification sont hachés (SHA-256), valables 24 heures et à usage unique. Pour un changement d'adresse, l'ancienne adresse reste active jusqu'au clic sur le lien envoyé à la nouvelle adresse ; l'email n'est remplacé qu'après cette confirmation.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [ ] | … | … |
| Connexions échouées enregistrées | [ ] | … | … |
| Suppressions (logiques et définitives) enregistrées | [ ] | … | … |
| Changements de rôle enregistrés | [ ] | … | … |
| Écran `/admin/journal` réservé à l'administrateur | [ ] | … | … |
| Liste paginée avec filtre par action, utilisateur et date | [ ] | … | … |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [ ] | … | … |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| … | … |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [ ] | … | … |
| Enregistrement automatique à chaque changement de statut | [ ] | … | … |
| Affichage chronologique dans le détail d'une commande | [ ] | … | … |
| Transitions de statut autorisées définies et contrôlées côté serveur | [ ] | … | … |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| … | … | … |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | … |
| Jeton de réinitialisation déjà utilisé | Refusé | … |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | … |
| Plusieurs demandes rapprochées | Limite appliquée | … |
| Accès au journal avec un compte non administrateur | Refus (403) | … |
| Changement de statut non autorisé par un utilisateur | Refus | … |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
