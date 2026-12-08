<?php

namespace App\Repositories;

use PDO;
use RuntimeException;

class EmpruntRepository
{
    public function __construct(private PDO $db) {}

    public function getAllWithLignes(): array
    {
        $rows = $this->db->query("
            SELECT
                c.id AS emprunt_id,
                c.date_commande AS date_emprunt,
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
            ORDER BY c.date_commande DESC, cl.id ASC
        ")->fetchAll();

        $grouped = [];
        foreach ($rows as $row) {
            $eid = (int) $row['emprunt_id'];
            if (!isset($grouped[$eid])) {
                $grouped[$eid] = [
                    'id' => $eid,
                    'date_emprunt' => $row['date_emprunt'],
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
            $checkStock = $this->db->prepare('SELECT quantite_disponible FROM produit_stock WHERE id_produit = :id');
            foreach ($livreIds as $lid) {
                $checkStock->execute([':id' => $lid]);
                $dispo = (int) $checkStock->fetchColumn();
                if ($dispo <= 0) {
                    throw new RuntimeException("Le produit #$lid n'a plus de stock disponible.");
                }
            }

            $insEmp = $this->db->prepare('INSERT INTO commande (date_commande, id_membre, nombre_produits) VALUES (datetime("now", "localtime"), :m, :nb)');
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
