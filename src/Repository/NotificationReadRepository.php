<?php

namespace App\Repository;

use App\Entity\NotificationRead;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NotificationRead>
 */
class NotificationReadRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NotificationRead::class);
    }

    /**
     * @return array<string, \DateTimeImmutable>
     */
    public function getReadKeysForUser(User $user): array
    {
        $rows = $this->createQueryBuilder('nr')
            ->select('nr.notifKey, nr.readAt')
            ->andWhere('nr.user = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getArrayResult();

        $map = [];
        foreach ($rows as $row) {
            $map[$row['notifKey']] = $row['readAt'];
        }

        return $map;
    }
}
