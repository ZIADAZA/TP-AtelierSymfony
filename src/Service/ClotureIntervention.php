<?php
namespace App\Service;

use App\Entity\Intervention;
use Doctrine\ORM\EntityManagerInterface;

class ClotureIntervention
{
    public function __construct(
        private EntityManagerInterface $em,
        private Notificateur $notificateur,
    ) {}

    public function cloturer(Intervention $intervention): void
    {
        $intervention->setStatut('clos');
        $this->em->flush();                  

        $machine = $intervention->getMachine();
        $this->notificateur->prevenir(
            $machine->getPersonne(),
            'Votre machine '.$machine->getSerie().' est réparée.'
        );
    }
}
