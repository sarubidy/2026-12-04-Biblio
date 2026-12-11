<?php

namespace App\Repositories;

use PDO;
use RuntimeException;

class EmpruntRepository
{
    public function __construct(private PDO $db) {}

    /**
     * @param array $filters statut ('en_cours'|'cloturee'), du / au (Y-m-d), categorie (id),
     *                       sort ('date'|'numero'|'client'|'nb_produits'|'statut'), dir ('ASC'|'DESC')
     */
    public function getAllWithLignes(array $filters = []): array
    {
        $where = [];
        $params = [];

        // En cours = au moins une ligne non clôturée ; clôturée = toutes les lignes clôturées
        if (($filters['statut'] ?? '') === 'en_retard') {
            $where[] = "EXISTS (SELECT 1 FROM commande_ligne x WHERE x.id_commande = c.id AND x.date_retour IS NULL AND datetime(c.date_echeance) < datetime('now', 'localtime'))";
        } elseif (($filters['statut'] ?? '') === 'en_cours') {
            $where[] = 'EXISTS (SELECT 1 FROM commande_ligne x WHERE x.id_commande = c.id AND x.date_retour IS NULL)';
        } elseif (($filters['statut'] ?? '') === 'cloturee') {
            $where[] = 'NOT EXISTS (SELECT 1 FROM commande_ligne x WHERE x.id_commande = c.id AND x.date_retour IS NULL)';
        }
        if (!empty($filters['du'])) {
            $where[] = 'date(c.date_commande) >= :du';
            $params[':du'] = $filters['du'];
        }
        if (!empty($filters['au'])) {
            $where[] = 'date(c.date_commande) <= :au';
            $params[':au'] = $filters['au'];
        }
        // Commandes contenant au moins un produit de la catégorie
        if (!empty($filters['categorie'])) {
            $where[] = 'EXISTS (SELECT 1 FROM commande_ligne y INNER JOIN produit py ON py.id = y.id_produit
                                WHERE y.id_commande = c.id AND py.id_categorie = :cat)';
            $params[':cat'] = (int) $filters['categorie'];
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // Tri : colonnes autorisées uniquement (jamais de valeur brute dans le SQL)
        $sortable = [
            'date' => 'c.date_commande',
            'numero' => 'c.id',
            'client' => 'm.nom COLLATE NOCASE {dir}, m.prenoms COLLATE NOCASE', // {dir} : sens aussi sur la 1re colonne
            'nb_produits' => 'c.nombre_produits',
            'statut' => '(SELECT COUNT(*) FROM commande_ligne o WHERE o.id_commande = c.id AND o.date_retour IS NULL)',
        ];
        $orderBy = $sortable[$filters['sort'] ?? 'date'] ?? $sortable['date'];
        $orderDir = strtoupper((string) ($filters['dir'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
        $orderBy = str_replace('{dir}', $orderDir, $orderBy);

        $stmt = $this->db->prepare("
            SELECT
                c.id AS emprunt_id,
                c.date_commande AS date_emprunt,
                c.date_echeance,
                c.nombre_produits AS nombre_livre,
                m.nom AS membre_nom,
                m.prenoms AS membre_prenoms,
                m.telephone AS membre_tel,
                cl.id AS fille_id,
                cl.date_retour,
                p.id AS livre_id,
                p.nom AS livre_titre
            FROM commande c
            INNER JOIN membre m ON m.id = c.id_membre
            INNER JOIN commande_ligne cl ON cl.id_commande = c.id
            INNER JOIN produit p ON p.id = cl.id_produit
            $whereSql
            ORDER BY $orderBy $orderDir, c.id DESC, cl.id ASC
        ");
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $grouped = [];
        foreach ($rows as $row) {
            $eid = (int) $row['emprunt_id'];
            if (!isset($grouped[$eid])) {
                $grouped[$eid] = [
                    'id' => $eid,
                    'date_emprunt' => $row['date_emprunt'],
                    'date_echeance' => $row['date_echeance'],
                    'nombre_livre' => (int) $row['nombre_livre'],
                    'membre' => trim($row['membre_nom'] . ' ' . $row['membre_prenoms']),
                    'telephone' => $row['membre_tel'],
                    'lignes' => [],
                ];
            }
            $grouped[$eid]['lignes'][] = [
                'fille_id' => (int) $row['fille_id'],
                'livre_id' => (int) $row['livre_id'],
                'titre' => $row['livre_titre'],
                'date_retour' => $row['date_retour'],
            ];
        }

        return array_values($grouped);
    }

    public function creerEmprunt(int $membreId, array $livreIds): int
    {
        $livreIds = array_values(array_unique(array_map('intval', $livreIds)));
        if (empty($livreIds)) {
            throw new RuntimeException('Sélectionnez au moins un produit.');
        }

        $this->db->beginTransaction();
        try {
            $checkStock = $this->db->prepare('
                SELECT ps.quantite_disponible
                FROM produit_stock ps
                INNER JOIN produit p ON p.id = ps.id_produit
                WHERE ps.id_produit = :id AND p.deleted_at IS NULL
            ');
            foreach ($livreIds as $lid) {
                $checkStock->execute([':id' => $lid]);
                $dispo = (int) $checkStock->fetchColumn();
                if ($dispo <= 0) {
                    throw new RuntimeException("Le produit #$lid n'a plus de stock disponible.");
                }
            }

            $insEmp = $this->db->prepare("INSERT INTO commande (date_commande, date_echeance, id_membre, nombre_produits) VALUES (datetime('now', 'localtime'), datetime('now', 'localtime', '+14 days'), :m, :nb)");
            $insEmp->execute([':m' => $membreId, ':nb' => count($livreIds)]);
            $empruntId = (int) $this->db->lastInsertId();

            $insFille = $this->db->prepare('INSERT INTO commande_ligne (id_commande, id_produit, date_retour) VALUES (:e, :l, NULL)');
            $decStock = $this->db->prepare('UPDATE produit_stock SET quantite_disponible = quantite_disponible - 1 WHERE id_produit = :l');

            foreach ($livreIds as $lid) {
                $insFille->execute([':e' => $empruntId, ':l' => $lid]);
                $decStock->execute([':l' => $lid]);
            }

            $this->db->commit();
            return $empruntId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function findByIdWithLignes(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                c.id AS emprunt_id,
                c.date_commande AS date_emprunt,
                c.date_echeance,
                c.nombre_produits AS nombre_livre,
                c.id_membre,
                m.nom AS membre_nom,
                m.prenoms AS membre_prenoms,
                m.email AS membre_email,
                m.telephone AS membre_tel
            FROM commande c
            INNER JOIN membre m ON m.id = c.id_membre
            WHERE c.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) return null;

        $lignesStmt = $this->db->prepare("
            SELECT cl.id AS fille_id, cl.id_produit AS livre_id, p.nom AS titre, cl.date_retour
            FROM commande_ligne cl
            INNER JOIN produit p ON p.id = cl.id_produit
            WHERE cl.id_commande = :id
            ORDER BY cl.id ASC
        ");
        $lignesStmt->execute([':id' => $id]);

        return [
            'id' => (int)$row['emprunt_id'],
            'date_emprunt' => $row['date_emprunt'],
            'date_echeance' => $row['date_echeance'],
            'nombre_livre' => (int)$row['nombre_livre'],
            'membre' => trim($row['membre_nom'] . ' ' . $row['membre_prenoms']),
            'email' => $row['membre_email'],
            'telephone' => $row['membre_tel'],
            'lignes' => $lignesStmt->fetchAll(),
        ];
    }

    public function validerRetour(int $filleId): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT id_produit, date_retour FROM commande_ligne WHERE id = :id');
            $stmt->execute([':id' => $filleId]);
            $ligne = $stmt->fetch();

            if (!$ligne) {
                throw new RuntimeException('Ligne de commande introuvable.');
            }
            if ($ligne['date_retour'] !== null) {
                throw new RuntimeException('Ce produit a déjà été clôturé.');
            }

            $upd = $this->db->prepare('UPDATE commande_ligne SET date_retour = datetime("now", "localtime") WHERE id = :id');
            $upd->execute([':id' => $filleId]);

            $inc = $this->db->prepare('UPDATE produit_stock SET quantite_disponible = quantite_disponible + 1 WHERE id_produit = :l');
            $inc->execute([':l' => (int) $ligne['id_produit']]);

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
