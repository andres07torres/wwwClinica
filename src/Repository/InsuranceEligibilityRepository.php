<?php

namespace App\Repository;

use App\Entity\InsuranceEligibility;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<InsuranceEligibility>
 */
class InsuranceEligibilityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InsuranceEligibility::class);
    }

    /**
     * @return InsuranceEligibility[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('ie')
            ->leftJoin('ie.patient', 'p')
            ->addSelect('p')
            ->leftJoin('ie.plan', 'pl')
            ->addSelect('pl')
            ->orderBy('ie.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('ie.policyNumber LIKE :q OR ie.status LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q OR pl.insurerName LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
