<?php

namespace App\Repository;

use App\Entity\InsurancePlan;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<InsurancePlan>
 */
class InsurancePlanRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InsurancePlan::class);
    }

    /**
     * @return InsurancePlan[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('ip')
            ->orderBy('ip.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('ip.code LIKE :q OR ip.insurerName LIKE :q OR ip.planName LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
