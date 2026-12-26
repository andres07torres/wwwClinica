<?php

namespace App\Repository;

use App\Entity\ClinicalAnamnesis;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ClinicalAnamnesis>
 */
class ClinicalAnamnesisRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ClinicalAnamnesis::class);
    }
}
