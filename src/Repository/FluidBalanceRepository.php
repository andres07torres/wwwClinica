<?php

namespace App\Repository;

use App\Entity\FluidBalance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FluidBalance>
 */
class FluidBalanceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FluidBalance::class);
    }

    /**
     * @return FluidBalance[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('f')
            ->leftJoin('f.patient', 'p')
            ->addSelect('p')
            ->orderBy('f.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('f.shift LIKE :q OR f.recordedBy LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
