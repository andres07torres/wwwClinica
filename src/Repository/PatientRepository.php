<?php

namespace App\Repository;

use App\Entity\Patient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Patient>
 */
class PatientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Patient::class);
    }

    /**
     * @return list<Patient>
     */
    public function searchActive(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('p')
            ->andWhere('p.isActive = true')
            ->orderBy('p.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('LOWER(p.firstName) LIKE :q OR LOWER(p.lastName) LIKE :q OR LOWER(p.documentNumber) LIKE :q OR LOWER(p.nhc) LIKE :q')
                ->setParameter('q', '%'.mb_strtolower($query).'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextNhc(): string
    {
        $year = (new \DateTimeImmutable())->format('Y');
        $lastId = (int) $this->createQueryBuilder('p')
            ->select('MAX(p.id)')
            ->getQuery()
            ->getSingleScalarResult();

        return sprintf('NHC-%s-%05d', $year, $lastId + 1);
    }
}
