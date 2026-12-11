<?php

namespace App\Repositories;

use PDO;

class AdminGerantRepository
{
    public function __construct(private PDO $db) {}

    // --- GÉRANT : CRUD Produits & Liste Membres ---
    public function createLivre(string $titre, int $auteurId, int $categorieId, int $stock, float $prixAchat, float $prixVente): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('INSERT INTO produit (nom, id_marque, id_categorie, prix_achat, prix_vente) VALUES (:t, :a, :c, :pa, :pv)');
            $stmt->execute([':t' => $titre, ':a' => $auteurId, ':c' => $categorieId, ':pa' => $prixAchat, ':pv' => $prixVente]);
            $livreId = (int) $this->db->lastInsertId();

            $stDispo = $this->db->prepare('INSERT INTO produit_stock (id_produit, quantite_disponible) VALUES (:l, :q)');
            $stDispo->execute([':l' => $livreId, ':q' => max(0, $stock)]);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updateLivre(int $id, string $titre, int $auteurId, int $categorieId, int $stock, float $prixAchat, float $prixVente): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('UPDATE produit SET nom = :t, id_marque = :a, id_categorie = :c, prix_achat = :pa, prix_vente = :pv WHERE id = :id');
            $stmt->execute([':t' => $titre, ':a' => $auteurId, ':c' => $categorieId, ':pa' => $prixAchat, ':pv' => $prixVente, ':id' => $id]);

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
        $stmt = $this->db->prepare('UPDATE produit SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id AND deleted_at IS NULL');
        $stmt->execute([':id' => $id]);
    }

    public function getDeletedProduits(): array
    {
        return $this->db->query('
            SELECT p.id, p.nom, p.prix_achat, p.prix_vente, p.deleted_at,
                   m.nom AS marque, c.libelle AS categorie,
                   COALESCE(ps.quantite_disponible, 0) AS disponible
            FROM produit p
            INNER JOIN marque m ON m.id = p.id_marque
            INNER JOIN categorie c ON c.id = p.id_categorie
            LEFT JOIN produit_stock ps ON ps.id_produit = p.id
            WHERE p.deleted_at IS NOT NULL
            ORDER BY p.deleted_at DESC, p.id DESC
        ')->fetchAll();
    }

    public function restoreLivre(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE produit SET deleted_at = NULL WHERE id = :id AND deleted_at IS NOT NULL');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function permanentlyDeleteLivre(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM produit WHERE id = :id AND deleted_at IS NOT NULL');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function getAllMembres(?string $roleFilter = null): array
    {
        $sql = "
            SELECT m.id, m.nom, m.prenoms, m.email, m.telephone, m.date_naissance, m.role_id, r.nom AS role_nom
            FROM membre m
            INNER JOIN roles r ON r.id = m.role_id
        ";
        $params = [];
        if ($roleFilter) {
            $sql .= ' WHERE r.nom = :role';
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
        // Les produits supprimés logiquement référencent toujours la catégorie (FK).
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM produit WHERE id_categorie = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function deleteCategory(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM categorie WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    // --- ADMIN : Dashboard, Rôles & Staff (gérant / bibliothécaire) ---
    public function getDashboardMetrics(): array
    {
        $valeurs = $this->db->query('
            SELECT
                COALESCE(SUM(COALESCE(ps.quantite_disponible, 0) * p.prix_achat), 0) AS valeur_stock,
                COALESCE(SUM(COALESCE(ps.quantite_disponible, 0) * p.prix_vente), 0) AS valeur_vente_stock,
                COALESCE(SUM(COALESCE(ps.quantite_disponible, 0) * (p.prix_vente - p.prix_achat)), 0) AS marge_potentielle
            FROM produit p
            LEFT JOIN produit_stock ps ON ps.id_produit = p.id
            WHERE p.deleted_at IS NULL
        ')->fetch();
        return [
            'total_livres' => (int) $this->db->query('SELECT COUNT(*) FROM produit WHERE deleted_at IS NULL')->fetchColumn(),
            'exemplaires_dispo' => (int) $this->db->query('SELECT COALESCE(SUM(ps.quantite_disponible), 0) FROM produit_stock ps INNER JOIN produit p ON p.id = ps.id_produit WHERE p.deleted_at IS NULL')->fetchColumn(),
            'emprunts_en_cours' => (int) $this->db->query('SELECT COUNT(*) FROM commande_ligne WHERE date_retour IS NULL')->fetchColumn(),
            'emprunts_rendus' => (int) $this->db->query('SELECT COUNT(*) FROM commande_ligne WHERE date_retour IS NOT NULL')->fetchColumn(),
            'total_membres' => (int) $this->db->query('SELECT COUNT(*) FROM membre')->fetchColumn(),
            'valeur_stock' => (float) $valeurs['valeur_stock'],
            'valeur_vente_stock' => (float) $valeurs['valeur_vente_stock'],
            'marge_potentielle' => (float) $valeurs['marge_potentielle'],
            'par_role' => $this->db->query('
                SELECT r.nom, COUNT(m.id) AS total
                FROM roles r
                LEFT JOIN membre m ON m.role_id = r.id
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
