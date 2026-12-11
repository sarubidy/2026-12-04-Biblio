<?php

namespace App\Repositories;

use PDO;

class CatalogueRepository
{
    public function __construct(private PDO $db) {}

    public function getHomeStats(): array
    {
        return [
            'livres' => (int) $this->db->query('SELECT COUNT(*) FROM produit WHERE deleted_at IS NULL')->fetchColumn(),
            'disponibles' => (int) $this->db->query('SELECT COALESCE(SUM(ps.quantite_disponible), 0) FROM produit_stock ps INNER JOIN produit p ON p.id = ps.id_produit WHERE p.deleted_at IS NULL')->fetchColumn(),
            'auteurs' => (int) $this->db->query('SELECT COUNT(*) FROM marque')->fetchColumn(),
            'categories' => (int) $this->db->query('SELECT COUNT(*) FROM categorie')->fetchColumn(),
        ];
    }

    public function getRecentLivres(int $limit = 4): array
    {
        $stmt = $this->db->prepare("
            SELECT p.id, p.nom AS titre, m.nom AS auteur_nom, m.prenoms AS auteur_prenoms,
                   c.libelle AS categorie, COALESCE(ps.quantite_disponible, 0) AS disponible
            FROM produit p
            INNER JOIN marque m ON m.id = p.id_marque
            INNER JOIN categorie c ON c.id = p.id_categorie
            LEFT JOIN produit_stock ps ON ps.id_produit = p.id
            WHERE p.deleted_at IS NULL
            ORDER BY p.id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategoriesWithCount(): array
    {
        return $this->db->query("
            SELECT c.id, c.libelle, COUNT(p.id) AS nb_livres
            FROM categorie c
            LEFT JOIN produit p ON p.id_categorie = c.id AND p.deleted_at IS NULL
            GROUP BY c.id, c.libelle
            ORDER BY c.libelle ASC
        ")->fetchAll();
    }

    public function getAuteursWithCount(): array
    {
        return $this->db->query("
            SELECT m.id, m.nom, m.prenoms, m.date_naissance, COUNT(p.id) AS nb_livres
            FROM marque m
            LEFT JOIN produit p ON p.id_marque = m.id AND p.deleted_at IS NULL
            GROUP BY m.id, m.nom, m.prenoms, m.date_naissance
            ORDER BY m.nom ASC, m.prenoms ASC
        ")->fetchAll();
    }

    public function paginateLivres(string $search = '', ?int $categorieId = null, ?int $auteurId = null, string $sort = 'titre', string $dir = 'ASC', int $page = 1, int $perPage = 8, ?string $statut = null, ?int $stockMax = null): array
    {
        $allowedSort = [
            'id' => 'p.id',
            'titre' => 'p.nom',
            'auteur' => 'm.nom',
            'categorie' => 'c.libelle',
            'dispo' => 'ps.quantite_disponible',
            'prix_achat' => 'p.prix_achat',
            'prix_vente' => 'p.prix_vente',
        ];
        $orderBy = $allowedSort[$sort] ?? 'p.nom';
        $orderDir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $where = ['p.deleted_at IS NULL'];
        $params = [];

        if ($search !== '') {
            $where[] = '(p.nom LIKE :q OR m.nom LIKE :q OR m.prenoms LIKE :q)';
            $params[':q'] = '%' . $search . '%';
        }
        if ($categorieId) {
            $where[] = 'p.id_categorie = :cat';
            $params[':cat'] = $categorieId;
        }
        if ($auteurId) {
            $where[] = 'p.id_marque = :aut';
            $params[':aut'] = $auteurId;
        }
        // Statut du stock : 'en_stock' (>0) ou 'rupture' (0 ou aucune ligne de stock)
        if ($statut === 'en_stock') {
            $where[] = 'COALESCE(ps.quantite_disponible, 0) > 0';
        } elseif ($statut === 'rupture') {
            $where[] = 'COALESCE(ps.quantite_disponible, 0) <= 0';
        }
        if ($stockMax !== null) {
            $where[] = 'COALESCE(ps.quantite_disponible, 0) <= :stock_max';
            $params[':stock_max'] = $stockMax;
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM produit p
            INNER JOIN marque m ON m.id = p.id_marque
            INNER JOIN categorie c ON c.id = p.id_categorie
            LEFT JOIN produit_stock ps ON ps.id_produit = p.id
            $whereSql
        ");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare("
            SELECT p.id, p.nom AS titre, p.prix_achat, p.prix_vente, p.id_marque AS id_auteur, p.id_categorie,
                   m.nom AS auteur_nom, m.prenoms AS auteur_prenoms,
                   c.libelle AS categorie,
                   COALESCE(ps.quantite_disponible, 0) AS disponible
            FROM produit p
            INNER JOIN marque m ON m.id = p.id_marque
            INNER JOIN categorie c ON c.id = p.id_categorie
            LEFT JOIN produit_stock ps ON ps.id_produit = p.id
            $whereSql
            ORDER BY $orderBy $orderDir, p.id ASC
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    public function findLivreDetail(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT p.id, p.nom AS titre, p.id_marque AS id_auteur, p.id_categorie,
                   m.nom AS auteur_nom, m.prenoms AS auteur_prenoms, m.date_naissance AS auteur_naissance,
                   c.libelle AS categorie,
                   COALESCE(ps.quantite_disponible, 0) AS disponible
            FROM produit p
            INNER JOIN marque m ON m.id = p.id_marque
            INNER JOIN categorie c ON c.id = p.id_categorie
            LEFT JOIN produit_stock ps ON ps.id_produit = p.id
            WHERE p.id = :id
              AND p.deleted_at IS NULL
        ");
        $stmt->execute([':id' => $id]);
        $livre = $stmt->fetch();
        if (!$livre) {
            return null;
        }

        $hist = $this->db->prepare("
            SELECT cl.id AS fille_id, c.id AS emprunt_id, c.date_commande AS date_emprunt, cl.date_retour,
                   mb.nom AS membre_nom, mb.prenoms AS membre_prenoms
            FROM commande_ligne cl
            INNER JOIN commande c ON c.id = cl.id_commande
            INNER JOIN membre mb ON mb.id = c.id_membre
            WHERE cl.id_produit = :id
            ORDER BY c.date_commande DESC
        ");
        $hist->execute([':id' => $id]);
        $livre['emprunts'] = $hist->fetchAll();

        return $livre;
    }
}
