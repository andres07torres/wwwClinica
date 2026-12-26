<?php

namespace App\Repository;

use App\Entity\Prescription;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Prescription>
 */
class PrescriptionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Prescription::class);
    }

    /**
     * @return list<Prescription>
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('rx')
            ->join('rx.patient', 'p')
            ->addSelect('p')
            ->orderBy('rx.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('LOWER(p.firstName) LIKE :q OR LOWER(p.lastName) LIKE :q OR LOWER(p.nhc) LIKE :q OR LOWER(rx.medication) LIKE :q OR LOWER(rx.prescriptionCode) LIKE :q')
                ->setParameter('q', '%'.mb_strtolower($query).'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextCode(): string
    {
        $year = (new \DateTimeImmutable())->format('Y');
        $lastId = (int) $this->createQueryBuilder('rx')
            ->select('MAX(rx.id)')
            ->getQuery()
            ->getSingleScalarResult();

        return sprintf('RX-%s-%05d', $year, $lastId + 1);
    }
}
