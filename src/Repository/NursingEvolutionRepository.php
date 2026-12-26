<?php

namespace App\Repository;

use App\Entity\NursingEvolution;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NursingEvolution>
 */
class NursingEvolutionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NursingEvolution::class);
    }

    /**
     * @return NursingEvolution[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('n')
            ->leftJoin('n.patient', 'p')
            ->addSelect('p')
            ->orderBy('n.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('n.shift LIKE :q OR n.patientCondition LIKE :q OR n.interventions LIKE :q OR n.recordedBy LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
