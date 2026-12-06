<?php

class ObjetRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère un objet par son ID avec toutes les infos jointes
     * (propriétaire, catégorie, status)
     */
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT 
                o.id,
                o.nom,
                o.description,
                o.prix_estim,
                c.nom AS categorie,
                s.nom AS status,
                u.id AS proprio_id,
                u.nom AS proprio_nom,
                u.prenom AS proprio_prenom,
                u.email AS proprio_email,
                u.telephone AS proprio_telephone,
                u.data_inscription AS proprio_inscription
            FROM objet o
            JOIN users u ON o.proprio_id = u.id
            JOIN categories c ON o.cat_id = c.id
            JOIN status_objet s ON o.status_id = s.id
            WHERE o.id = ?
        ";

        $st = $this->pdo->prepare($sql);
        $st->execute([$id]);
        $objet = $st->fetch();

        return $objet ?: null;
    }

    /**
     * Récupère toutes les images d'un objet
     */
    public function findImagesByObjetId(int $objetId): array
    {
        $sql = "SELECT id, nom_image FROM image_objet WHERE objet_id = ? ORDER BY id ASC";
        $st = $this->pdo->prepare($sql);
        $st->execute([$objetId]);
        return $st->fetchAll();
    }

    /**
     * Récupère les 3 derniers objets pour la page d'accueil (avec jointures)
     */
    public function findLatest(int $limit = 3): array
    {
        $sql = "
            SELECT 
                o.id,
                o.nom,
                o.description,
                o.prix_estim,
                c.nom AS categorie,
                s.nom AS status,
                u.nom AS proprio_nom,
                u.prenom AS proprio_prenom,
                (SELECT nom_image FROM image_objet WHERE objet_id = o.id ORDER BY id ASC LIMIT 1) AS image_principale
            FROM objet o
            JOIN users u ON o.proprio_id = u.id
            JOIN categories c ON o.cat_id = c.id
            JOIN status_objet s ON o.status_id = s.id
            ORDER BY o.id DESC
            LIMIT ?
        ";

        $st = $this->pdo->prepare($sql);
        $st->execute([$limit]);
        return $st->fetchAll();
    }
}
