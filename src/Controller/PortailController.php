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

    #[Route('/', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->render('portail/accueil.html.twig', [
            'title' => 'Accueil',
            'nom' => 'Mostefaoui',
            'prenom' => 'Yshem',
            'formation' => 'BUT Réseaux et Télécommunications',
        ]);
    }

    #[Route('/a-propos', name: 'app_apropos')]
    public function apropos(): Response
    {
        return $this->render('portail/apropos.html.twig', [
            'title' => 'À propos de moi',
            'nom' => 'Mostefaoui',
            'prenom' => 'Yshem',
            'formation' => 'BUT Réseaux et Télécommunications',
        ]);
    }

    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig', [
            'title' => 'Mon CV',
        ]);
    }

    #[Route('/formations', name: 'app_formations')]
    public function formations(): Response
    {
        return $this->render('portail/formations.html.twig', [
            'title' => 'Formations',
        ]);
    }

    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portail/portfolio.html.twig', [
            'title' => 'Portfolio',
        ]);
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('portail/contact.html.twig', [
            'title' => 'Contact',
        ]);
    }
}