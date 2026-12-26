<?php

namespace App\Repository;

use App\Entity\BillingTariff;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BillingTariff>
 */
class BillingTariffRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BillingTariff::class);
    }

    /**
     * @return BillingTariff[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('t')
            ->orderBy('t.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('t.code LIKE :q OR t.name LIKE :q OR t.category LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
