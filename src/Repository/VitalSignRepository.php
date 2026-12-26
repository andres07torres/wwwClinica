<?php

namespace App\Repository;

use App\Entity\VitalSign;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<VitalSign>
 */
class VitalSignRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VitalSign::class);
    }

    /**
     * @return VitalSign[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('v')
            ->leftJoin('v.patient', 'p')
            ->addSelect('p')
            ->orderBy('v.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('v.triageLevel LIKE :q OR v.recordedBy LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
