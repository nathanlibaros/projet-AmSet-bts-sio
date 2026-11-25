<?php

namespace App\Controller;

use App\Repository\CompetenceRepository;
use App\Repository\SalarieRepository;
use App\Repository\SiteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AccueilController extends AbstractController
{
    /**
     * Page d'accueil : présentation de l'outil et chiffres clés.
     */
    #[Route('/{_locale}', name: 'app_accueil', requirements: ['_locale' => 'fr|en'], methods: ['GET'])]
    public function accueil(
        SalarieRepository $salarieRepository,
        SiteRepository $siteRepository,
        CompetenceRepository $competenceRepository,
    ): Response {
        return $this->render('accueil/index.html.twig', [
            'nb_salaries' => $salarieRepository->count([]),
            'nb_sites' => $siteRepository->count([]),
            'nb_competences' => $competenceRepository->count([]),
            'effectifs' => $siteRepository->effectifs(),
            'competences' => $competenceRepository->avecEffectifs(),
        ]);
    }

    /**
     * Adresse racine et anciennes adresses sans langue : on redirige
     * vers la version dans la langue par défaut.
     */
    #[Route('/', methods: ['GET'])]
    public function racine(): Response
    {
        return $this->redirectToRoute('app_accueil', ['_locale' => $this->getParameter('kernel.default_locale')]);
    }

    #[Route('/salarie', methods: ['GET'])]
    public function ancienneListe(): Response
    {
        return $this->redirectToRoute('app_salarie_index', ['_locale' => $this->getParameter('kernel.default_locale')]);
    }

    #[Route('/recherche', methods: ['GET'])]
    public function ancienneRecherche(): Response
    {
        return $this->redirectToRoute('app_recherche', ['_locale' => $this->getParameter('kernel.default_locale')]);
    }
}
