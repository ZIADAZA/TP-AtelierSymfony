<?php
namespace App\Service;

use App\Repository\InterventionRepository;
use App\Repository\PieceRepository;

class StatistiquesAtelier
{
    public function __construct(
        private InterventionRepository $interventions,
        private PieceRepository $pieces,
    ) {}

    public function interventionsOuvertes(): int
    {
        return (int) $this->interventions->createQueryBuilder('i')
            ->select('COUNT(i.id)')
            ->andWhere("i.statut != 'clos'")
            ->getQuery()->getSingleScalarResult();
    }

    public function piecesJamaisUtilisees(): int
    {
        return (int) $this->pieces->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->andWhere('p.interventions IS EMPTY')   // pièce li ma3andha ta intervention
            ->getQuery()->getSingleScalarResult();
    }
}