<?php

namespace App\Repository;

use App\Entity\RoleProfile;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RoleProfile>
 */
class RoleProfileRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RoleProfile::class);
    }

    /**
     * @return RoleProfile[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('r')
            ->orderBy('r.id', 'ASC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('r.code LIKE :q OR r.name LIKE :q OR r.description LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
