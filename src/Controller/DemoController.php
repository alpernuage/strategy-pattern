<?php

namespace App\Controller;

use App\Service\Pattern\AnalysePatternService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DemoController extends AbstractController
{
    public function __construct(
        private readonly AnalysePatternService $analysePatternService
    ) {
    }

    #[Route('/demo', name: 'app_demo_if')]
    public function demoIf(): Response
    {
        // Création d'exemples de céréales
        $cereals = [
            'Ble',
            'Orge',
            'Tournesol',
            'Colza', // Céréal sans analyse
        ];

        $analyses = [];

        // Analyse de chaque céréal en utilisant des if/else
        foreach ($cereals as $cereal) {
            try {
                $analyse = $this->analysePatternService->analyserCereal($cereal);
                $analyses[] = [
                    'cereal' => $cereal,
                    'analyse' => $analyse,
                    'success' => true,
                ];
            } catch (\InvalidArgumentException $e) {
                $analyses[] = [
                    'cereal' => $cereal,
                    'error' => $e->getMessage(),
                    'success' => false,
                ];
            }
        }

        return $this->render('demo/index.html.twig', [
            'analyses' => $analyses,
            'method' => 'if/else',
        ]);
    }
}
