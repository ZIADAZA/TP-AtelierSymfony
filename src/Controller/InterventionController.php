<?php

namespace App\Controller;

use App\Entity\Intervention;
use App\Repository\InterventionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InterventionController extends AbstractController
{
    #[Route('/', name: 'accueil')]
    public function accueil(): Response
    {
        return $this->redirectToRoute('interventions_index');
    }

    #[Route('/interventions', name: 'interventions_index')]
    public function index(Request $request, InterventionRepository $repo): Response
    {
        $mot = trim($request->query->getString('q'));   
        return $this->render('intervention/index.html.twig', [
            'interventions' => $repo->chercherOuvertes($mot),
            'q' => $mot,
        ]);
    }

    #[Route('/interventions/{id}', name: 'interventions_show', requirements: ['id' => '\d+'])]
    public function show(Intervention $intervention): Response
    {
        return $this->render('intervention/show.html.twig', ['intervention' => $intervention]);
    }
}
