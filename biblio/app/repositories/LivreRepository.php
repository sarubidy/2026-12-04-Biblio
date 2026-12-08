<?php

namespace App\Repositories;

use PDO;

class LivreRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query('SELECT id, libelle FROM categorie ORDER BY libelle ASC');
        return $stmt->fetchAll();
    }

    public function paginate(
        string $search = '',
        ?int $categorieId = null,
        string $sort = 'titre',
        string $direction = 'ASC',
        int $page = 1,
        int $perPage = 10
    ): array {
        $allowedSort = [
            'titre' => 'l.titre',
            'auteur' => 'a.nom',
            'categorie' => 'c.libelle',
            'dispo' => 'ld.nombre_livre_disponible',
        ];

        $orderBy = $allowedSort[$sort] ?? 'l.titre';
        $orderDir = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(l.titre LIKE :search OR a.nom LIKE :search OR a.prenoms LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        if ($categorieId !== null && $categorieId > 0) {
            $where[] = 'l.id_categorie = :categorie_id';
            $params[':categorie_id'] = $categorieId;
        }

        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        // Comptage total pour la pagination
        $countSql = "
            SELECT COUNT(*)
            FROM livre l
            INNER JOIN auteur a ON a.id = l.id_auteur
            INNER JOIN categorie c ON c.id = l.id_categorie
            LEFT JOIN livre_dispo ld ON ld.id_livre = l.id
            $whereSql
        ";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Requête principale (évite le N+1)
        $sql = "
            SELECT
                l.id,
                l.titre,
                a.nom AS auteur_nom,
                a.prenoms AS auteur_prenoms,
                c.libelle AS categorie,
                COALESCE(ld.nombre_livre_disponible, 0) AS disponible
            FROM livre l
            INNER JOIN auteur a ON a.id = l.id_auteur
            INNER JOIN categorie c ON c.id = l.id_categorie
            LEFT JOIN livre_dispo ld ON ld.id_livre = l.id
            $whereSql
            ORDER BY $orderBy $orderDir, l.id ASC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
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

    public function findDetailById(int $id): ?array
    {
        $sql = "
            SELECT
                l.id,
                l.titre,
                l.id_auteur,
                l.id_categorie,
                a.nom AS auteur_nom,
                a.prenoms AS auteur_prenoms,
                a.date_naissance AS auteur_naissance,
                c.libelle AS categorie,
                COALESCE(ld.nombre_livre_disponible, 0) AS disponible
            FROM livre l
            INNER JOIN auteur a ON a.id = l.id_auteur
            INNER JOIN categorie c ON c.id = l.id_categorie
            LEFT JOIN livre_dispo ld ON ld.id_livre = l.id
            WHERE l.id = :id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $livre = $stmt->fetch();

        if (!$livre) {
            return null;
        }

        // Historique des emprunts liés à ce livre
        $histSql = "
            SELECT
                e.id AS emprunt_id,
                e.date_emprunt,
                ef.date_retour,
                m.nom AS membre_nom,
                m.prenoms AS membre_prenoms
            FROM emprunt_fille ef
            INNER JOIN emprunt e ON e.id = ef.id_emprunt
            INNER JOIN membre m ON m.id = e.id_membre
            WHERE ef.id_livre = :id
            ORDER BY e.date_emprunt DESC
        ";
        $histStmt = $this->db->prepare($histSql);
        $histStmt->execute([':id' => $id]);
        $livre['emprunts'] = $histStmt->fetchAll();

        return $livre;
    }
}