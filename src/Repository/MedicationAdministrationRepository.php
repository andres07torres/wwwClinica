<?php

namespace App\Repository;

use App\Entity\MedicationAdministration;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MedicationAdministration>
 */
class MedicationAdministrationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MedicationAdministration::class);
    }

    /**
     * @return MedicationAdministration[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('m')
            ->leftJoin('m.patient', 'p')
            ->addSelect('p')
            ->orderBy('m.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('m.medicationName LIKE :q OR m.route LIKE :q OR m.status LIKE :q OR m.administeredBy LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
