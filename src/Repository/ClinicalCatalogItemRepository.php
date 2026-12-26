<?php

namespace App\Repository;

use App\Entity\ClinicalCatalogItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ClinicalCatalogItem>
 */
class ClinicalCatalogItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ClinicalCatalogItem::class);
    }

    /**
     * @return ClinicalCatalogItem[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('c')
            ->orderBy('c.catalogType', 'ASC')
            ->addOrderBy('c.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('c.catalogType LIKE :q OR c.code LIKE :q OR c.name LIKE :q OR c.description LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
