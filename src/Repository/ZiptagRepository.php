<?php

namespace App\Repository;

use App\Entity\Ziptag;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Ziptag>
 */
class ZiptagRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ziptag::class);
    }

    public function findBySerialNumber(string $serialNumber): ?Ziptag
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.serialNumber = :serial')
            ->setParameter('serial', $serialNumber)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
