<?php

namespace App\Repository;

use App\Entity\PharmacyBatch;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PharmacyBatch>
 */
class PharmacyBatchRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PharmacyBatch::class);
    }

    /**
     * @return PharmacyBatch[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('b')
            ->leftJoin('b.item', 'i')
            ->addSelect('i')
            ->orderBy('b.expiryDate', 'ASC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('b.batchNumber LIKE :q OR b.supplier LIKE :q OR i.name LIKE :q OR i.code LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return PharmacyBatch[]
     */
    public function findExpiringSoon(int $days = 60): array
    {
        $limit = new \DateTimeImmutable(sprintf('+%d days', $days));

        return $this->createQueryBuilder('b')
            ->leftJoin('b.item', 'i')
            ->addSelect('i')
            ->andWhere('b.expiryDate <= :limit')
            ->setParameter('limit', $limit)
            ->orderBy('b.expiryDate', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
