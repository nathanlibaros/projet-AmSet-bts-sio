<?php

namespace App\Repository;

use App\Entity\Salarie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Salarie>
 */
class SalarieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Salarie::class);
    }

    /**
     * Recherche par nom, site et/ou compétences.
     * Un salarié est retourné s'il possède AU MOINS une des compétences cochées.
     *
     * @param int[] $competenceIds
     * @return Salarie[]
     */
    public function rechercher(?int $siteId, array $competenceIds = [], ?string $nom = null): array
    {
        $qb = $this->createQueryBuilder('s')
            ->leftJoin('s.site', 'si')->addSelect('si')
            ->leftJoin('s.competences', 'c')->addSelect('c')
            ->orderBy('s.nom', 'ASC');

        // Recherche sur le nom ou le prénom, sans tenir compte de la casse ni des espaces
        if ($nom) {
            $qb->andWhere($qb->expr()->orX(
                   $qb->expr()->like('LOWER(s.nom)', ':nom'),
                   $qb->expr()->like('LOWER(s.prenom)', ':nom')
               ))
               ->setParameter('nom', '%' . mb_strtolower(trim($nom)) . '%');
        }

        if ($siteId) {
            $qb->andWhere('si.id = :site')->setParameter('site', $siteId);
        }

        if ($competenceIds) {
            $sub = $this->createQueryBuilder('s2')
                ->select('s2.id')
                ->join('s2.competences', 'c2')
                ->where('c2.id IN (:comps)');
            $qb->andWhere($qb->expr()->in('s.id', $sub->getDQL()))
               ->setParameter('comps', $competenceIds);
        }

        return $qb->getQuery()->getResult();
    }
}
