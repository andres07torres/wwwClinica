<?php

namespace App\Repository;

use App\Entity\InsuranceSettlement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<InsuranceSettlement>
 */
class InsuranceSettlementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InsuranceSettlement::class);
    }

    /**
     * @return InsuranceSettlement[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('s')
            ->leftJoin('s.plan', 'pl')
            ->addSelect('pl')
            ->orderBy('s.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('s.settlementCode LIKE :q OR s.periodLabel LIKE :q OR s.status LIKE :q OR pl.insurerName LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextCode(): string
    {
        $year = date('Y');
        $prefix = sprintf('LIQ-%s-', $year);

        $last = $this->createQueryBuilder('s')
            ->select('s.settlementCode')
            ->andWhere('s.settlementCode LIKE :prefix')
            ->setParameter('prefix', $prefix.'%')
            ->orderBy('s.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        $nextNumber = 1;
        if ($last !== null && isset($last['settlementCode'])) {
            $parts = explode('-', $last['settlementCode']);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s%05d', $prefix, $nextNumber);
    }
}
