<?php

namespace App\Repository;

use App\Entity\CashRegisterClose;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CashRegisterClose>
 */
class CashRegisterCloseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CashRegisterClose::class);
    }

    /**
     * @return CashRegisterClose[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('c')
            ->orderBy('c.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('c.closeCode LIKE :q OR c.shift LIKE :q OR c.closedBy LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextCode(): string
    {
        $year = date('Y');
        $prefix = sprintf('CAJA-%s-', $year);

        $last = $this->createQueryBuilder('c')
            ->select('c.closeCode')
            ->andWhere('c.closeCode LIKE :prefix')
            ->setParameter('prefix', $prefix.'%')
            ->orderBy('c.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        $nextNumber = 1;
        if ($last !== null && isset($last['closeCode'])) {
            $parts = explode('-', $last['closeCode']);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s%05d', $prefix, $nextNumber);
    }
}
