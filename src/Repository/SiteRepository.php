<?php

namespace App\Repository;

use App\Entity\Site;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Site>
 */
class SiteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Site::class);
    }

    /**
     * Nombre de salariés par site, pour la page d'accueil.
     *
     * @return array<int, array{id: int, nom: string, nb: int}>
     */
    public function effectifs(): array
    {
        return $this->createQueryBuilder('si')
            ->select('si.id AS id', 'si.nom AS nom', 'COUNT(s.id) AS nb')
            ->leftJoin('si.salaries', 's')
            ->groupBy('si.id')
            ->orderBy('si.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
