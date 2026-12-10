<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PortailController extends AbstractController
{
    #[Route('/portail', name: 'app_portail')]
    public function index(): Response
    {
        return $this->render('portail/index.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }

    #[Route('/', name: 'app_eportfolio')]
    public function eportfolio(): Response
    {
        return $this->render('portail/eportfolio.html.twig', [
            'title' => 'Mon Eportfolio',
            'nom' => 'Mostefaoui',
            'prenom' => 'Yshem',
            'formation' => 'BUT Réseaux et Télécommunications',
        ]);
    }
}
