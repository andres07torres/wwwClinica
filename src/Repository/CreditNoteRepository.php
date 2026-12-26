<?php

namespace App\Repository;

use App\Entity\CreditNote;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CreditNote>
 */
class CreditNoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CreditNote::class);
    }

    /**
     * @return CreditNote[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('cn')
            ->leftJoin('cn.invoice', 'i')
            ->addSelect('i')
            ->orderBy('cn.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('cn.creditNoteNumber LIKE :q OR cn.reason LIKE :q OR cn.issuedBy LIKE :q OR i.invoiceNumber LIKE :q OR i.customerName LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextCode(): string
    {
        $year = date('Y');
        $prefix = sprintf('NC-%s-', $year);

        $last = $this->createQueryBuilder('cn')
            ->select('cn.creditNoteNumber')
            ->andWhere('cn.creditNoteNumber LIKE :prefix')
            ->setParameter('prefix', $prefix.'%')
            ->orderBy('cn.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        $nextNumber = 1;
        if ($last !== null && isset($last['creditNoteNumber'])) {
            $parts = explode('-', $last['creditNoteNumber']);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s%05d', $prefix, $nextNumber);
    }
}
