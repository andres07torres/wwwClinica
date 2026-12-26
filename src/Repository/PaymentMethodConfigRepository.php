<?php

namespace App\Repository;

use App\Entity\PaymentMethodConfig;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PaymentMethodConfig>
 */
class PaymentMethodConfigRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymentMethodConfig::class);
    }

    /**
     * @return PaymentMethodConfig[]
     */
    public function search(string $query = ''): array
    {
        $qb = $this->createQueryBuilder('pm')
            ->orderBy('pm.id', 'DESC');

        $query = trim($query);
        if ($query !== '') {
            $qb->andWhere('pm.name LIKE :q OR pm.methodType LIKE :q OR pm.accountReference LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
