<?php

namespace App\Repository;

use App\Entity\BillingPayment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BillingPayment>
 */
class BillingPaymentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BillingPayment::class);
    }

    /**
     * @return BillingPayment[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('b')
            ->leftJoin('b.patient', 'p')
            ->addSelect('p')
            ->orderBy('b.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('b.receiptNumber LIKE :q OR b.concept LIKE :q OR b.paymentMethod LIKE :q OR b.cashierName LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextCode(): string
    {
        $year = date('Y');
        $prefix = sprintf('COB-%s-', $year);

        $last = $this->createQueryBuilder('b')
            ->select('b.receiptNumber')
            ->andWhere('b.receiptNumber LIKE :prefix')
            ->setParameter('prefix', $prefix.'%')
            ->orderBy('b.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        $nextNumber = 1;
        if ($last !== null && isset($last['receiptNumber'])) {
            $parts = explode('-', $last['receiptNumber']);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s%05d', $prefix, $nextNumber);
    }
}
