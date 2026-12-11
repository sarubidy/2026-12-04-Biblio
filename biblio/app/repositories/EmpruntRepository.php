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
     * @param int|null $membreId restriction de droits : ne renvoyer que les commandes de ce membre
     */
    public function getAllWithLignes(array $filters = [], ?int $membreId = null): array
    {
        $where = [];
        $params = [];

        // Restriction de droits : un utilisateur ne voit que ses propres commandes
        if ($membreId !== null) {
            $where[] = 'c.id_membre = :membre_id';
            $params[':membre_id'] = $membreId;
        }

        // En cours = au moins une ligne non clôturée ; clôturée = toutes les lignes clôturées
        if (($filters['statut'] ?? '') === 'en_cours') {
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
                c.nombre_produits AS nombre_livre,
                c.statut,
                c.total,
                c.id_membre,
                m.nom AS membre_nom,
                m.prenoms AS membre_prenoms,
                m.telephone AS membre_tel,
                cl.id AS fille_id,
                cl.date_retour,
                cl.unit_price,
                cl.quantite,
                p.id AS livre_id,
                p.nom AS livre_titre
            FROM commande c
            INNER JOIN membre m ON m.id = c.id_membre
            LEFT JOIN commande_ligne cl ON cl.id_commande = c.id
            LEFT JOIN produit p ON p.id = cl.id_produit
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
                    'nombre_livre' => (int) $row['nombre_livre'],
                    'statut' => $row['statut'] ?? 'draft',
                    'total' => (float) ($row['total'] ?? 0),
                    'id_membre' => (int) $row['id_membre'],
                    'membre' => trim($row['membre_nom'] . ' ' . $row['membre_prenoms']),
                    'telephone' => $row['membre_tel'],
                    'lignes' => [],
                ];
            }
            if ($row['fille_id'] !== null) {
                $grouped[$eid]['lignes'][] = [
                    'fille_id' => (int) $row['fille_id'],
                    'livre_id' => (int) $row['livre_id'],
                    'titre' => $row['livre_titre'],
                    'date_retour' => $row['date_retour'],
                    'unit_price' => (float) ($row['unit_price'] ?? 0),
                    'quantite' => (int) ($row['quantite'] ?? 1),
                ];
            }
        }

        return array_values($grouped);
    }

    public function findByIdWithLignes(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                c.id AS emprunt_id,
                c.date_commande AS date_emprunt,
                c.nombre_produits AS nombre_livre,
                c.statut,
                c.total,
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
            SELECT cl.id AS fille_id, cl.id_produit AS livre_id, p.nom AS titre, cl.date_retour, cl.unit_price, cl.quantite
            FROM commande_ligne cl
            INNER JOIN produit p ON p.id = cl.id_produit
            WHERE cl.id_commande = :id
            ORDER BY cl.id ASC
        ");
        $lignesStmt->execute([':id' => $id]);

        return [
            'id' => (int)$row['emprunt_id'],
            'date_emprunt' => $row['date_emprunt'],
            'nombre_livre' => (int)$row['nombre_livre'],
            'statut' => $row['statut'] ?? 'draft',
            'total' => (float) ($row['total'] ?? 0),
            'id_membre' => (int)$row['id_membre'],
            'membre' => trim($row['membre_nom'] . ' ' . $row['membre_prenoms']),
            'email' => $row['membre_email'],
            'telephone' => $row['membre_tel'],
            'lignes' => $lignesStmt->fetchAll(),
        ];
    }

    public function creerEmprunt(int $membreId, array $livreIds): int
    {
        $livreIds = array_values(array_unique(array_map('intval', $livreIds)));
        if (empty($livreIds)) {
            throw new RuntimeException('Sélectionnez au moins un produit.');
        }

        $this->db->beginTransaction();
        try {
            $checkProduit = $this->db->prepare('SELECT prix, COALESCE((SELECT quantite_disponible FROM produit_stock WHERE id_produit = produit.id), 0) AS dispo FROM produit WHERE id = :id AND deleted_at IS NULL');
            $total = 0.0;
            $prices = [];

            foreach ($livreIds as $lid) {
                $checkProduit->execute([':id' => $lid]);
                $p = $checkProduit->fetch();
                if (!$p) {
                    throw new RuntimeException("Produit #$lid introuvable.");
                }
                $dispo = (int) $p['dispo'];
                if ($dispo <= 0) {
                    throw new RuntimeException("Le produit #$lid n'a plus de stock disponible.");
                }
                $prices[$lid] = (float) $p['prix'];
                $total += (float) $p['prix']; // quantite = 1
            }

            $insEmp = $this->db->prepare('INSERT INTO commande (date_commande, id_membre, nombre_produits, statut, total) VALUES (datetime("now", "localtime"), :m, :nb, :statut, :total)');
            $insEmp->execute([':m' => $membreId, ':nb' => count($livreIds), ':statut' => 'draft', ':total' => $total]);
            $empruntId = (int) $this->db->lastInsertId();

            $insFille = $this->db->prepare('INSERT INTO commande_ligne (id_commande, id_produit, unit_price, quantite, date_retour) VALUES (:e, :l, :prix, 1, NULL)');
            $decStock = $this->db->prepare('UPDATE produit_stock SET quantite_disponible = quantite_disponible - 1 WHERE id_produit = :l AND quantite_disponible > 0');

            foreach ($livreIds as $lid) {
                $insFille->execute([':e' => $empruntId, ':l' => $lid, ':prix' => $prices[$lid]]);
                $decStock->execute([':l' => $lid]);
            }

            $this->db->commit();
            return $empruntId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function recalcTotal(int $commandeId): void
    {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(unit_price * quantite), 0) FROM commande_ligne WHERE id_commande = :id');
        $stmt->execute([':id' => $commandeId]);
        $total = (float) $stmt->fetchColumn();

        $countStmt = $this->db->prepare('SELECT COUNT(*) FROM commande_ligne WHERE id_commande = :id');
        $countStmt->execute([':id' => $commandeId]);
        $nb = (int) $countStmt->fetchColumn();

        $upd = $this->db->prepare('UPDATE commande SET total = :total, nombre_produits = :nb WHERE id = :id');
        $upd->execute([':total' => $total, ':nb' => $nb, ':id' => $commandeId]);
    }

    public function addLine(int $commandeId, int $produitId): void
    {
        $this->db->beginTransaction();
        try {
            $cmd = $this->getCommandeForUpdate($commandeId);
            if ($cmd['statut'] !== 'draft') {
                throw new RuntimeException('Seules les commandes en brouillon peuvent être modifiées.');
            }

            $pstmt = $this->db->prepare('SELECT prix, COALESCE((SELECT quantite_disponible FROM produit_stock WHERE id_produit = produit.id), 0) AS dispo FROM produit WHERE id = :id AND deleted_at IS NULL');
            $pstmt->execute([':id' => $produitId]);
            $p = $pstmt->fetch();
            if (!$p) throw new RuntimeException('Produit introuvable.');
            if ((int)$p['dispo'] <= 0) throw new RuntimeException('Stock insuffisant pour ce produit.');

            $ins = $this->db->prepare('INSERT INTO commande_ligne (id_commande, id_produit, unit_price, quantite, date_retour) VALUES (:c, :p, :prix, 1, NULL)');
            $ins->execute([':c' => $commandeId, ':p' => $produitId, ':prix' => (float)$p['prix']]);

            $dec = $this->db->prepare('UPDATE produit_stock SET quantite_disponible = quantite_disponible - 1 WHERE id_produit = :p AND quantite_disponible > 0');
            $dec->execute([':p' => $produitId]);

            $this->recalcTotal($commandeId);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function removeLine(int $lineId): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT cl.id, cl.id_commande, cl.id_produit, c.statut FROM commande_ligne cl INNER JOIN commande c ON c.id = cl.id_commande WHERE cl.id = :id');
            $stmt->execute([':id' => $lineId]);
            $line = $stmt->fetch();
            if (!$line) throw new RuntimeException('Ligne introuvable.');
            if ($line['statut'] !== 'draft') throw new RuntimeException('Seules les commandes en brouillon peuvent être modifiées.');

            $del = $this->db->prepare('DELETE FROM commande_ligne WHERE id = :id');
            $del->execute([':id' => $lineId]);

            $inc = $this->db->prepare('UPDATE produit_stock SET quantite_disponible = quantite_disponible + 1 WHERE id_produit = :p');
            $inc->execute([':p' => (int)$line['id_produit']]);

            $commandeId = (int)$line['id_commande'];
            $this->recalcTotal($commandeId);
            $this->db->commit();
            return $commandeId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updateStatus(int $commandeId, string $newStatus): void
    {
        $allowed = ['draft', 'validated', 'delivered', 'cancelled'];
        if (!in_array($newStatus, $allowed, true)) {
            throw new RuntimeException('Statut invalide.');
        }

        $this->db->beginTransaction();
        try {
            $cmd = $this->getCommandeForUpdate($commandeId);
            $current = $cmd['statut'];

            $transitions = [
                'draft' => ['validated', 'cancelled'],
                'validated' => ['delivered', 'cancelled'],
                'delivered' => [],
                'cancelled' => [],
            ];
            if (!in_array($newStatus, $transitions[$current] ?? [], true)) {
                throw new RuntimeException("Transition de statut non autorisée ($current -> $newStatus).");
            }

            if ($newStatus === 'cancelled') {
                // restituer le stock des lignes non clôturées
                $lines = $this->db->prepare('SELECT id_produit, date_retour FROM commande_ligne WHERE id_commande = :id');
                $lines->execute([':id' => $commandeId]);
                $inc = $this->db->prepare('UPDATE produit_stock SET quantite_disponible = quantite_disponible + 1 WHERE id_produit = :p');
                $close = $this->db->prepare('UPDATE commande_ligne SET date_retour = datetime("now", "localtime") WHERE id_commande = :id AND date_retour IS NULL');
                foreach ($lines->fetchAll() as $l) {
                    if ($l['date_retour'] === null) {
                        $inc->execute([':p' => (int)$l['id_produit']]);
                    }
                }
                $close->execute([':id' => $commandeId]);
            }

            if ($newStatus === 'delivered') {
                $close = $this->db->prepare('UPDATE commande_ligne SET date_retour = COALESCE(date_retour, datetime("now", "localtime")) WHERE id_commande = :id');
                $close->execute([':id' => $commandeId]);
            }

            $upd = $this->db->prepare('UPDATE commande SET statut = :s WHERE id = :id');
            $upd->execute([':s' => $newStatus, ':id' => $commandeId]);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function getCommandeForUpdate(int $commandeId): array
    {
        $stmt = $this->db->prepare('SELECT id, id_membre, statut, total FROM commande WHERE id = :id');
        $stmt->execute([':id' => $commandeId]);
        $cmd = $stmt->fetch();
        if (!$cmd) {
            throw new RuntimeException('Commande introuvable.');
        }
        return $cmd;
    }

    public function getCommandeOwnerId(int $commandeId): ?int
    {
        $stmt = $this->db->prepare('SELECT id_membre FROM commande WHERE id = :id');
        $stmt->execute([':id' => $commandeId]);
        $val = $stmt->fetchColumn();
        return $val === false ? null : (int)$val;
    }

    public function validerRetour(int $filleId): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT cl.id_produit, cl.date_retour, cl.id_commande, c.statut FROM commande_ligne cl INNER JOIN commande c ON c.id = cl.id_commande WHERE cl.id = :id');
            $stmt->execute([':id' => $filleId]);
            $ligne = $stmt->fetch();

            if (!$ligne) {
                throw new RuntimeException('Ligne de commande introuvable.');
            }
            if ($ligne['date_retour'] !== null) {
                throw new RuntimeException('Ce produit a déjà été clôturé.');
            }
            if (in_array($ligne['statut'], ['cancelled'], true)) {
                throw new RuntimeException('Commande annulée.');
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