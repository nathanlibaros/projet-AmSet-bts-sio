<?php

namespace App\Repository;

use App\Entity\Competence;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Competence>
 */
class CompetenceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Competence::class);
    }

    /**
     * Compétences avec le nombre de salariés qui les possèdent,
     * de la plus répandue à la moins répandue.
     *
     * @return array<int, array{competence: Competence, nb: int}>
     */
    public function avecEffectifs(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c AS competence', 'COUNT(s.id) AS nb')
            ->leftJoin('c.salaries', 's')
            ->groupBy('c.id')
            ->orderBy('nb', 'DESC')
            ->addOrderBy('c.libelle', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
