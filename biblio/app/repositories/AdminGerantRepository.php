<?php

namespace App\Repositories;

use PDO;

class AdminGerantRepository
{
    public function __construct(private PDO $db) {}

    // --- GÉRANT : CRUD Produits & Liste Membres ---
    public function createLivre(string $titre, float $prix, int $auteurId, int $categorieId, int $stock): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('INSERT INTO produit (nom, prix, id_marque, id_categorie) VALUES (:t, :p, :a, :c)');
            $stmt->execute([':t' => $titre, ':p' => max(0, $prix), ':a' => $auteurId, ':c' => $categorieId]);
            $livreId = (int) $this->db->lastInsertId();

            $stDispo = $this->db->prepare('INSERT INTO produit_stock (id_produit, quantite_disponible) VALUES (:l, :q)');
            $stDispo->execute([':l' => $livreId, ':q' => max(0, $stock)]);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updateLivre(int $id, string $titre, float $prix, int $auteurId, int $categorieId, int $stock): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('UPDATE produit SET nom = :t, prix = :p, id_marque = :a, id_categorie = :c WHERE id = :id');
            $stmt->execute([':t' => $titre, ':p' => max(0, $prix), ':a' => $auteurId, ':c' => $categorieId, ':id' => $id]);

            $stDispo = $this->db->prepare('
                INSERT INTO produit_stock (id_produit, quantite_disponible) VALUES (:id, :q)
                ON CONFLICT(id_produit) DO UPDATE SET quantite_disponible = excluded.quantite_disponible
            ');
            $stDispo->execute([':id' => $id, ':q' => max(0, $stock)]);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function deleteLivre(int $id): void
    {
        // Suppression logique : on marque la ligne, on ne l'efface pas.
        $stmt = $this->db->prepare("UPDATE produit SET deleted_at = datetime('now','localtime') WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute([':id' => $id]);
    }

    public function hardDeleteLivre(int $id): void
    {
        // Suppression définitive (admin uniquement). Refusée si le produit apparaît dans une commande.
        $stmt = $this->db->prepare('DELETE FROM produit WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public function countLignesForProduit(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM commande_ligne WHERE id_produit = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function getAllMembres(?string $roleFilter = null): array
    {
        $sql = "
            SELECT m.id, m.nom, m.prenoms, m.email, m.telephone, m.date_naissance, m.role_id, r.nom AS role_nom
            FROM membre m
            INNER JOIN roles r ON r.id = m.role_id
            WHERE m.deleted_at IS NULL
        ";
        $params = [];
        if ($roleFilter) {
            $sql .= ' AND r.nom = :role';
            $params[':role'] = $roleFilter;
        }
        $sql .= ' ORDER BY m.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // --- CATEGORIES (Produits/Catégories) ---
    public function getCategories(): array
    {
        return $this->db->query('
            SELECT c.id, c.libelle, COUNT(p.id) AS nb_livres
            FROM categorie c
            LEFT JOIN produit p ON p.id_categorie = c.id AND p.deleted_at IS NULL
            WHERE c.deleted_at IS NULL
            GROUP BY c.id, c.libelle
            ORDER BY c.libelle ASC
        ')->fetchAll();
    }

    public function createCategory(string $libelle): void
    {
        $stmt = $this->db->prepare('INSERT INTO categorie (libelle) VALUES (:libelle)');
        $stmt->execute([':libelle' => trim($libelle)]);
    }

    public function updateCategory(int $id, string $libelle): void
    {
        $stmt = $this->db->prepare('UPDATE categorie SET libelle = :libelle WHERE id = :id');
        $stmt->execute([':libelle' => trim($libelle), ':id' => $id]);
    }

    public function countLivresInCategory(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM produit WHERE id_categorie = :id AND deleted_at IS NULL');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function countAllLivresInCategory(int $id): int
    {
        // Inclut les produits supprimés logiquement : une suppression définitive de la
        // catégorie les effacerait en cascade, donc on la refuse.
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM produit WHERE id_categorie = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function deleteCategory(int $id): void
    {
        // Suppression logique.
        $stmt = $this->db->prepare("UPDATE categorie SET deleted_at = datetime('now','localtime') WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute([':id' => $id]);
    }

    public function hardDeleteCategory(int $id): void
    {
        // Suppression définitive (admin uniquement). Refusée si des produits (même supprimés logiquement) y sont liés.
        $stmt = $this->db->prepare('DELETE FROM categorie WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    // --- ADMIN : Dashboard, Rôles & Staff (gérant / bibliothécaire) ---
    public function getDashboardMetrics(string $period = '30'): array
    {
        $days = in_array($period, ['7', '30', '90', '365'], true) ? (int) $period : 30;

        $stmtJour = $this->db->query("SELECT COUNT(*) FROM commande WHERE date(date_commande) = date('now','localtime')");
        $commandesJour = (int) $stmtJour->fetchColumn();

        $stmtAttente = $this->db->query("SELECT COUNT(*) FROM commande WHERE statut IN ('draft','validated')");
        $commandesEnAttente = (int) $stmtAttente->fetchColumn();

        $stmtCa = $this->db->prepare("SELECT COALESCE(SUM(total), 0) FROM commande WHERE statut IN ('validated','delivered') AND date(date_commande) >= date('now', :offset)");
        $stmtCa->execute([':offset' => '-' . $days . ' days']);
        $chiffreAffaires = (float) $stmtCa->fetchColumn();

        $stmtPeriode = $this->db->prepare("SELECT COUNT(*) FROM commande WHERE date(date_commande) >= date('now', :offset)");
        $stmtPeriode->execute([':offset' => '-' . $days . ' days']);
        $commandesPeriode = (int) $stmtPeriode->fetchColumn();

        // Évolution quotidienne (graphique)
        $stmtEvo = $this->db->prepare("
            SELECT date(date_commande) AS jour, COUNT(*) AS nb_commandes, COALESCE(SUM(total), 0) AS ca
            FROM commande
            WHERE date(date_commande) >= date('now', :offset)
            GROUP BY date(date_commande)
            ORDER BY jour ASC
        ");
        $stmtEvo->execute([':offset' => '-' . $days . ' days']);
        $evolution = $stmtEvo->fetchAll();

        return [
            'total_produits' => (int) $this->db->query('SELECT COUNT(*) FROM produit WHERE deleted_at IS NULL')->fetchColumn(),
            'total_livres' => (int) $this->db->query('SELECT COUNT(*) FROM produit WHERE deleted_at IS NULL')->fetchColumn(),
            'exemplaires_dispo' => (int) $this->db->query('SELECT COALESCE(SUM(ps.quantite_disponible), 0) FROM produit_stock ps INNER JOIN produit p ON p.id = ps.id_produit WHERE p.deleted_at IS NULL')->fetchColumn(),
            'emprunts_en_cours' => (int) $this->db->query('SELECT COUNT(*) FROM commande_ligne WHERE date_retour IS NULL')->fetchColumn(),
            'emprunts_rendus' => (int) $this->db->query('SELECT COUNT(*) FROM commande_ligne WHERE date_retour IS NOT NULL')->fetchColumn(),
            'total_membres' => (int) $this->db->query('SELECT COUNT(*) FROM membre WHERE deleted_at IS NULL')->fetchColumn(),
            'commandes_jour' => $commandesJour,
            'commandes_en_attente' => $commandesEnAttente,
            'commandes_periode' => $commandesPeriode,
            'chiffre_affaires' => $chiffreAffaires,
            'periode' => $days,
            'evolution' => $evolution,
            'par_role' => $this->db->query('
                SELECT r.nom, COUNT(m.id) AS total
                FROM roles r
                LEFT JOIN membre m ON m.role_id = r.id AND m.deleted_at IS NULL
                GROUP BY r.id, r.nom
            ')->fetchAll(),
        ];
    }

    public function getRoles(): array
    {
        return $this->db->query('SELECT id, nom FROM roles ORDER BY id ASC')->fetchAll();
    }

    public function createRole(string $nom): void
    {
        $stmt = $this->db->prepare('INSERT INTO roles (nom) VALUES (:nom)');
        $stmt->execute([':nom' => strtolower(trim($nom))]);
    }

    public function updateRole(int $id, string $nom): void
    {
        $stmt = $this->db->prepare('UPDATE roles SET nom = :nom WHERE id = :id');
        $stmt->execute([':nom' => strtolower(trim($nom)), ':id' => $id]);
    }

    public function deleteRole(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM roles WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public function updateUserRole(int $membreId, int $roleId): void
    {
        $stmt = $this->db->prepare('UPDATE membre SET role_id = :r WHERE id = :m');
        $stmt->execute([':r' => $roleId, ':m' => $membreId]);
    }

    public function createStaffUser(string $nom, string $prenoms, string $email, string $telephone, string $password, int $roleId): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('
            INSERT INTO membre (nom, prenoms, email, password_hash, telephone, role_id)
            VALUES (:nom, :prenoms, :email, :hash, :tel, :role)
        ');
        $stmt->execute([
            ':nom' => $nom,
            ':prenoms' => $prenoms,
            ':email' => $email,
            ':hash' => $hash,
            ':tel' => $telephone,
            ':role' => $roleId,
        ]);
    }
}
