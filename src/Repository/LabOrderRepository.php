<?php

namespace App\Repository;

use App\Entity\LabOrder;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LabOrder>
 */
class LabOrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LabOrder::class);
    }

    /**
     * @return LabOrder[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('l')
            ->leftJoin('l.patient', 'p')
            ->addSelect('p')
            ->orderBy('l.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere(
                'l.orderCode LIKE :q OR l.examName LIKE :q OR l.category LIKE :q OR l.requestedBy LIKE :q OR l.sampleCode LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q'
            )
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return LabOrder[]
     */
    public function findImagingStudies(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('l')
            ->leftJoin('l.patient', 'p')
            ->addSelect('p')
            ->andWhere('l.category != :lab OR l.studyUid IS NOT NULL OR l.pacsUrl IS NOT NULL')
            ->setParameter('lab', 'Laboratorio clínico')
            ->orderBy('l.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('l.orderCode LIKE :q OR l.examName LIKE :q OR l.modality LIKE :q OR l.studyUid LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return LabOrder[]
     */
    public function findCriticalAlerts(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('l')
            ->leftJoin('l.patient', 'p')
            ->addSelect('p')
            ->andWhere('l.isCritical = true OR l.priority = :stat')
            ->setParameter('stat', 'STAT')
            ->orderBy('l.criticalAcknowledged', 'ASC')
            ->addOrderBy('l.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('l.orderCode LIKE :q OR l.examName LIKE :q OR l.resultValue LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR p.nhc LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextCode(): string
    {
        $year = date('Y');
        $prefix = sprintf('LAB-%s-', $year);

        $last = $this->createQueryBuilder('l')
            ->select('l.orderCode')
            ->andWhere('l.orderCode LIKE :prefix')
            ->setParameter('prefix', $prefix.'%')
            ->orderBy('l.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        $nextNumber = 1;
        if ($last !== null && isset($last['orderCode'])) {
            $parts = explode('-', $last['orderCode']);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s%05d', $prefix, $nextNumber);
    }

    public function generateSampleCode(int $orderId): string
    {
        return sprintf('MUE-%s-%05d', date('Y'), $orderId);
    }
}
