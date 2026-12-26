<?php

namespace App\Repository;

use App\Entity\AuditLog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AuditLog>
 */
class AuditLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AuditLog::class);
    }

    /**
     * @return AuditLog[]
     */
    public function search(string $query = '', ?string $actionFilter = null): array
    {
        $qb = $this->createQueryBuilder('a')
            ->orderBy('a.id', 'DESC')
            ->setMaxResults(200);

        if ($actionFilter !== null) {
            $qb->andWhere('a.action = :action')
                ->setParameter('action', $actionFilter);
        }

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('a.actorEmail LIKE :q OR a.actorName LIKE :q OR a.action LIKE :q OR a.module LIKE :q OR a.description LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
