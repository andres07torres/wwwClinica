<?php

namespace App\Repository;

use App\Entity\Appointment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Appointment>
 */
class AppointmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Appointment::class);
    }

    /**
     * @return list<Appointment>
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('a')
            ->join('a.patient', 'p')
            ->addSelect('p')
            ->orderBy('a.scheduledAt', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('LOWER(p.firstName) LIKE :q OR LOWER(p.lastName) LIKE :q OR LOWER(p.nhc) LIKE :q OR LOWER(a.doctorName) LIKE :q OR LOWER(a.specialty) LIKE :q')
                ->setParameter('q', '%'.mb_strtolower($query).'%');
        }

        return $qb->getQuery()->getResult();
    }
}
