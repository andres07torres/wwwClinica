<?php

namespace App\Repository;

use App\Entity\PharmacyMovement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PharmacyMovement>
 */
class PharmacyMovementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PharmacyMovement::class);
    }

    /**
     * @return PharmacyMovement[]
     */
    public function search(string $query = '', ?string $movementType = null): array
    {
        $qb = $this->createQueryBuilder('m')
            ->leftJoin('m.item', 'i')
            ->addSelect('i')
            ->leftJoin('m.patient', 'p')
            ->addSelect('p')
            ->orderBy('m.id', 'DESC');

        if ($movementType !== null) {
            $qb->andWhere('m.movementType = :type')
                ->setParameter('type', $movementType);
        }

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('m.reference LIKE :q OR m.supplierName LIKE :q OR m.performedBy LIKE :q OR i.name LIKE :q OR i.code LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
