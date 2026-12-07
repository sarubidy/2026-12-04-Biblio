<?php

namespace App\Repositories;

use PDO;

class CatalogueRepository
{
    public function __construct(private PDO $db) {}

    public function getHomeStats(): array
    {
        return [
            'livres' => (int) $this->db->query('SELECT COUNT(*) FROM livre')->fetchColumn(),
            'disponibles' => (int) $this->db->query('SELECT COALESCE(SUM(nombre_livre_disponible), 0) FROM livre_dispo')->fetchColumn(),
            'auteurs' => (int) $this->db->query('SELECT COUNT(*) FROM auteur')->fetchColumn(),
            'categories' => (int) $this->db->query('SELECT COUNT(*) FROM categorie')->fetchColumn(),
        ];
    }

    public function getRecentLivres(int $limit = 4): array
    {
        $stmt = $this->db->prepare("
            SELECT l.id, l.titre, a.nom AS auteur_nom, a.prenoms AS auteur_prenoms,
                   c.libelle AS categorie, COALESCE(ld.nombre_livre_disponible, 0) AS disponible
            FROM livre l
            INNER JOIN auteur a ON a.id = l.id_auteur
            INNER JOIN categorie c ON c.id = l.id_categorie
            LEFT JOIN livre_dispo ld ON ld.id_livre = l.id
            ORDER BY l.id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategoriesWithCount(): array
    {
        return $this->db->query("
            SELECT c.id, c.libelle, COUNT(l.id) AS nb_livres
            FROM categorie c
            LEFT JOIN livre l ON l.id_categorie = c.id
            GROUP BY c.id, c.libelle
            ORDER BY c.libelle ASC
        ")->fetchAll();
    }

    public function getAuteursWithCount(): array
    {
        return $this->db->query("
            SELECT a.id, a.nom, a.prenoms, a.date_naissance, COUNT(l.id) AS nb_livres
            FROM auteur a
            LEFT JOIN livre l ON l.id_auteur = a.id
            GROUP BY a.id, a.nom, a.prenoms, a.date_naissance
            ORDER BY a.nom ASC, a.prenoms ASC
        ")->fetchAll();
    }

    public function paginateLivres(string $search = '', ?int $categorieId = null, ?int $auteurId = null, string $sort = 'titre', string $dir = 'ASC', int $page = 1, int $perPage = 8): array
    {
        $allowedSort = [
            'titre' => 'l.titre',
            'auteur' => 'a.nom',
            'categorie' => 'c.libelle',
            'dispo' => 'ld.nombre_livre_disponible',
        ];
        $orderBy = $allowedSort[$sort] ?? 'l.titre';
        $orderDir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(l.titre LIKE :q OR a.nom LIKE :q OR a.prenoms LIKE :q)';
            $params[':q'] = '%' . $search . '%';
        }
        if ($categorieId) {
            $where[] = 'l.id_categorie = :cat';
            $params[':cat'] = $categorieId;
        }
        if ($auteurId) {
            $where[] = 'l.id_auteur = :aut';
            $params[':aut'] = $auteurId;
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM livre l
            INNER JOIN auteur a ON a.id = l.id_auteur
            INNER JOIN categorie c ON c.id = l.id_categorie
            LEFT JOIN livre_dispo ld ON ld.id_livre = l.id
            $whereSql
        ");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare("
            SELECT l.id, l.titre, l.id_auteur, l.id_categorie,
                   a.nom AS auteur_nom, a.prenoms AS auteur_prenoms,
                   c.libelle AS categorie,
                   COALESCE(ld.nombre_livre_disponible, 0) AS disponible
            FROM livre l
            INNER JOIN auteur a ON a.id = l.id_auteur
            INNER JOIN categorie c ON c.id = l.id_categorie
            LEFT JOIN livre_dispo ld ON ld.id_livre = l.id
            $whereSql
            ORDER BY $orderBy $orderDir, l.id ASC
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
            SELECT l.id, l.titre, l.id_auteur, l.id_categorie,
                   a.nom AS auteur_nom, a.prenoms AS auteur_prenoms, a.date_naissance AS auteur_naissance,
                   c.libelle AS categorie,
                   COALESCE(ld.nombre_livre_disponible, 0) AS disponible
            FROM livre l
            INNER JOIN auteur a ON a.id = l.id_auteur
            INNER JOIN categorie c ON c.id = l.id_categorie
            LEFT JOIN livre_dispo ld ON ld.id_livre = l.id
            WHERE l.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $livre = $stmt->fetch();
        if (!$livre) {
            return null;
        }

        $hist = $this->db->prepare("
            SELECT ef.id AS fille_id, e.id AS emprunt_id, e.date_emprunt, ef.date_retour,
                   m.nom AS membre_nom, m.prenoms AS membre_prenoms
            FROM emprunt_fille ef
            INNER JOIN emprunt e ON e.id = ef.id_emprunt
            INNER JOIN membre m ON m.id = e.id_membre
            WHERE ef.id_livre = :id
            ORDER BY e.date_emprunt DESC
        ");
        $hist->execute([':id' => $id]);
        $livre['emprunts'] = $hist->fetchAll();

        return $livre;
    }
}