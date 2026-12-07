<?php

use App\Services\AuthGuard;

class GestionnaireController
{
    public static function rapport()
    {
        AuthGuard::requireMinRole('gestionnaire');
        $pdo = Flight::db();

        $stats = [
            'total_articles' => 0,
            'total_membres' => 0,
            'emprunts_total' => 0,
            'emprunts_en_cours' => 0,
            'articles_rupture' => 0,
            'stock_total' => 0,
        ];

        try { $stats['total_articles'] = (int)$pdo->query("SELECT COUNT(*) FROM livre")->fetchColumn(); } catch (Throwable $e) {}
        try { $stats['total_membres'] = (int)$pdo->query("SELECT COUNT(*) FROM membre")->fetchColumn(); } catch (Throwable $e) {}
        try { $stats['emprunts_total'] = (int)$pdo->query("SELECT COUNT(*) FROM emprunt")->fetchColumn(); } catch (Throwable $e) {}
        try { $stats['emprunts_en_cours'] = (int)$pdo->query("SELECT COUNT(*) FROM emprunt WHERE date_retour_effectif IS NULL")->fetchColumn(); } catch (Throwable $e) {}
        try { $stats['articles_rupture'] = (int)$pdo->query("SELECT COUNT(*) FROM stock WHERE nombre_livre_disponible <= 0")->fetchColumn(); } catch (Throwable $e) {}
        try { $stats['stock_total'] = (int)$pdo->query("SELECT COALESCE(SUM(nombre_livre_disponible),0) FROM stock")->fetchColumn(); } catch (Throwable $e) {}

        $lowStock = [];
        $recentEmprunts = [];
        try {
            $stmt = $pdo->query("SELECT l.titre, s.nombre_livre_disponible as stock
                                 FROM stock s JOIN livre l ON l.id = s.id_livre
                                 ORDER BY s.nombre_livre_disponible ASC, l.titre ASC LIMIT 8");
            $lowStock = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Throwable $e) {}

        try {
            $stmt = $pdo->query("SELECT e.id, l.titre, m.nom, m.prenoms, e.date_emprunt, e.date_retour_prevue, e.date_retour_effectif
                                 FROM emprunt e
                                 JOIN livre l ON l.id = e.id_livre
                                 JOIN membre m ON m.id = e.id_membre
                                 ORDER BY e.date_emprunt DESC, e.id DESC LIMIT 8");
            $recentEmprunts = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Throwable $e) {}

        Flight::render('gestionnaire/rapport', [
            'stats' => $stats,
            'lowStock' => $lowStock,
            'recentEmprunts' => $recentEmprunts,
            'user' => AuthGuard::currentUser(),
        ]);
    }
}
