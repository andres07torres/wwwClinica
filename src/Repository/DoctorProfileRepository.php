<?php

namespace App\Repository;

use App\Entity\DoctorProfile;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DoctorProfile>
 */
class DoctorProfileRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DoctorProfile::class);
    }

    /**
     * @return DoctorProfile[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('d')
            ->leftJoin('d.location', 'l')
            ->addSelect('l')
            ->orderBy('d.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('d.fullName LIKE :q OR d.specialty LIKE :q OR d.licenseNumber LIKE :q OR l.name LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
