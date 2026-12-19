<?php

namespace App\Controller;

use App\Entity\Personne;
use App\Repository\PersonneRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PersonneController extends AbstractController
{
    #[Route('/personnes', name: 'personnes_index')]
    public function index(PersonneRepository $repo): Response
    {
        return $this->render('personne/index.html.twig', ['personnes' => $repo->findAvecMachines()]);
    }

    #[Route('/personnes/{id}', name: 'personnes_show', requirements: ['id' => '\d+'])]
    public function show(Personne $personne): Response
    {
     return $this->render('personne/show.html.twig', ['personne' => $personne]);
    }
}
