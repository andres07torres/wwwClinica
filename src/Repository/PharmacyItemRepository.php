<?php

namespace App\Repository;

use App\Entity\PharmacyItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PharmacyItem>
 */
class PharmacyItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PharmacyItem::class);
    }

    /**
     * @return PharmacyItem[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('i')
            ->orderBy('i.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('i.code LIKE :q OR i.name LIKE :q OR i.category LIKE :q OR i.presentation LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return PharmacyItem[]
     */
    public function findLowStock(): array
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.isActive = true')
            ->andWhere('i.currentStock <= i.minStock')
            ->orderBy('i.currentStock', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
