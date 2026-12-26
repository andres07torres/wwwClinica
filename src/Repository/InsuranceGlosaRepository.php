<?php

namespace App\Repository;

use App\Entity\InsuranceGlosa;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<InsuranceGlosa>
 */
class InsuranceGlosaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InsuranceGlosa::class);
    }

    /**
     * @return InsuranceGlosa[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('g')
            ->leftJoin('g.settlement', 's')
            ->addSelect('s')
            ->leftJoin('s.plan', 'pl')
            ->addSelect('pl')
            ->orderBy('g.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('g.glosaCode LIKE :q OR g.reason LIKE :q OR g.status LIKE :q OR s.settlementCode LIKE :q OR pl.insurerName LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextCode(): string
    {
        $year = date('Y');
        $prefix = sprintf('GLO-%s-', $year);

        $last = $this->createQueryBuilder('g')
            ->select('g.glosaCode')
            ->andWhere('g.glosaCode LIKE :prefix')
            ->setParameter('prefix', $prefix.'%')
            ->orderBy('g.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        $nextNumber = 1;
        if ($last !== null && isset($last['glosaCode'])) {
            $parts = explode('-', $last['glosaCode']);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s%05d', $prefix, $nextNumber);
    }
}
