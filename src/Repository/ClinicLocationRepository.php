<?php

namespace App\Repository;

use App\Entity\ClinicLocation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ClinicLocation>
 */
class ClinicLocationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ClinicLocation::class);
    }

    /**
     * @return ClinicLocation[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('l')
            ->orderBy('l.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('l.code LIKE :q OR l.name LIKE :q OR l.officeName LIKE :q OR l.address LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
