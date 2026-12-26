<?php

namespace App\Repository;

use App\Entity\InsuranceAuthorization;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<InsuranceAuthorization>
 */
class InsuranceAuthorizationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InsuranceAuthorization::class);
    }

    /**
     * @return InsuranceAuthorization[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('ia')
            ->leftJoin('ia.patient', 'p')
            ->addSelect('p')
            ->leftJoin('ia.plan', 'pl')
            ->addSelect('pl')
            ->orderBy('ia.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('ia.authCode LIKE :q OR ia.procedureName LIKE :q OR ia.status LIKE :q OR p.firstName LIKE :q OR p.lastName LIKE :q OR pl.insurerName LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function generateNextCode(): string
    {
        $year = date('Y');
        $prefix = sprintf('AUT-%s-', $year);

        $last = $this->createQueryBuilder('ia')
            ->select('ia.authCode')
            ->andWhere('ia.authCode LIKE :prefix')
            ->setParameter('prefix', $prefix.'%')
            ->orderBy('ia.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        $nextNumber = 1;
        if ($last !== null && isset($last['authCode'])) {
            $parts = explode('-', $last['authCode']);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s%05d', $prefix, $nextNumber);
    }
}
