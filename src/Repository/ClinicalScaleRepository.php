<?php

namespace App\Repository;

use App\Entity\ClinicalScale;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ClinicalScale>
 */
class ClinicalScaleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ClinicalScale::class);
    }

    /**
     * @return ClinicalScale[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('c')
            ->leftJoin('c.patient', 'p')
            ->addSelect('p')
            ->orderBy('c.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('c.scaleName LIKE :q OR c.interpretation LIKE :q OR c.recordedBy LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
