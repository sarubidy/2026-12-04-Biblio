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
                e.id AS emprunt_id,
                e.date_emprunt,
                e.nombre_livre,
                m.nom AS membre_nom,
                m.prenoms AS membre_prenoms,
                m.telephone AS membre_tel,
                ef.id AS fille_id,
                ef.date_retour,
                l.id AS livre_id,
                l.titre AS livre_titre
            FROM emprunt e
            INNER JOIN membre m ON m.id = e.id_membre
            INNER JOIN emprunt_fille ef ON ef.id_emprunt = e.id
            INNER JOIN livre l ON l.id = ef.id_livre
            ORDER BY e.date_emprunt DESC, ef.id ASC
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
            throw new RuntimeException('Sélectionnez au moins un livre.');
        }

        $this->db->beginTransaction();
        try {
            $checkStock = $this->db->prepare('SELECT nombre_livre_disponible FROM livre_dispo WHERE id_livre = :id');
            foreach ($livreIds as $lid) {
                $checkStock->execute([':id' => $lid]);
                $dispo = (int) $checkStock->fetchColumn();
                if ($dispo <= 0) {
                    throw new RuntimeException("Le livre #$lid n'a plus d'exemplaire disponible.");
                }
            }

            $insEmp = $this->db->prepare('INSERT INTO emprunt (date_emprunt, id_membre, nombre_livre) VALUES (datetime("now", "localtime"), :m, :nb)');
            $insEmp->execute([':m' => $membreId, ':nb' => count($livreIds)]);
            $empruntId = (int) $this->db->lastInsertId();

            $insFille = $this->db->prepare('INSERT INTO emprunt_fille (id_emprunt, id_livre, date_retour) VALUES (:e, :l, NULL)');
            $decStock = $this->db->prepare('UPDATE livre_dispo SET nombre_livre_disponible = nombre_livre_disponible - 1 WHERE id_livre = :l');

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

    public function validerRetour(int $filleId): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT id_livre, date_retour FROM emprunt_fille WHERE id = :id');
            $stmt->execute([':id' => $filleId]);
            $ligne = $stmt->fetch();

            if (!$ligne) {
                throw new RuntimeException('Ligne d\'emprunt introuvable.');
            }
            if ($ligne['date_retour'] !== null) {
                throw new RuntimeException('Ce livre a déjà été rendu.');
            }

            $upd = $this->db->prepare('UPDATE emprunt_fille SET date_retour = datetime("now", "localtime") WHERE id = :id');
            $upd->execute([':id' => $filleId]);

            $inc = $this->db->prepare('UPDATE livre_dispo SET nombre_livre_disponible = nombre_livre_disponible + 1 WHERE id_livre = :l');
            $inc->execute([':l' => (int) $ligne['id_livre']]);

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}