<?php

class ObjetService
{
    private $repo;

    public function __construct(ObjetRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Récupère un objet complet (infos + images) par son ID
     * Retourne null si l'objet n'existe pas
     */
    public function getObjetDetail(int $id): ?array
    {
        $objet = $this->repo->findById($id);
        if (!$objet) {
            return null;
        }

        $objet['images'] = $this->repo->findImagesByObjetId($id);

        return $objet;
    }

    /**
     * Récupère les derniers objets pour la page d'accueil
     */
    public function getLatestObjets(int $limit = 3): array
    {
        return $this->repo->findLatest($limit);
    }
}
