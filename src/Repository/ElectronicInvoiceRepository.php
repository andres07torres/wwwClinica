<?php

namespace App\Repository;

use App\Entity\ElectronicInvoice;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ElectronicInvoice>
 */
class ElectronicInvoiceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ElectronicInvoice::class);
    }

    /**
     * @return ElectronicInvoice[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.patient', 'p')
            ->addSelect('p')
            ->orderBy('e.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('e.invoiceNumber LIKE :q OR e.customerName LIKE :q OR e.customerDocument LIKE :q OR e.authStatus LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextNumber(): string
    {
        $prefix = '001-001-';

        $last = $this->createQueryBuilder('e')
            ->select('e.invoiceNumber')
            ->andWhere('e.invoiceNumber LIKE :prefix')
            ->setParameter('prefix', $prefix.'%')
            ->orderBy('e.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        $nextNumber = 1;
        if ($last !== null && isset($last['invoiceNumber'])) {
            $parts = explode('-', $last['invoiceNumber']);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s%09d', $prefix, $nextNumber);
    }
}
