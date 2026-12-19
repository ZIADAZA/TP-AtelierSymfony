<?php

namespace App\Repository;

use App\Entity\Piece;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Piece>
 */
class PieceRepository extends ServiceEntityRepository
{
    public function findAvecInterventions(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.interventions', 'i')->addSelect('i')
            ->orderBy('p.nom')
            ->getQuery()->getResult();
    }

    public function findUneAvecInterventionsEtMachines(int $id): ?Piece
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.interventions', 'i')->addSelect('i')
            ->leftJoin('i.machine', 'm')->addSelect('m')
            ->andWhere('p.id = :id')->setParameter('id', $id)
            ->orderBy('i.id')
            ->getQuery()->getOneOrNullResult();
    }

//    /**
//     * @return Piece[] Returns an array of Piece objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Piece
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
