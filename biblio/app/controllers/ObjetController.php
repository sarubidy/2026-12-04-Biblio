<?php

class ObjetController
{
    /**
     * Affiche la page de détail d'un objet
     * Route: GET /objet/@id
     */
    public static function showDetail(int $id)
    {
        try {
            $pdo = Flight::db();
            $repo = new ObjetRepository($pdo);
            $service = new ObjetService($repo);

            $objet = $service->getObjetDetail($id);

            if (!$objet) {
                Flight::halt(404, 'Objet introuvable');
                return;
            }

            Flight::render('objet/detail', [
                'objet' => $objet
            ]);
        } catch (Throwable $e) {
            Flight::halt(500, 'Erreur serveur : ' . $e->getMessage());
        }
    }
}
