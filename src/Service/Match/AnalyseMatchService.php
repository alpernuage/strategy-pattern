<?php

namespace App\Service\Match;

use App\Service\If\AnalyseBleService;
use App\Service\If\AnalyseOrgeService;
use App\Service\If\AnalyseTournesolService;

class AnalyseMatchService
{
    private AnalyseBleService $bleService;
    private AnalyseOrgeService $orgeService;
    private AnalyseTournesolService $tournesolService;

    public function __construct()
{
    $this->bleService = new AnalyseBleService();
    $this->orgeService = new AnalyseOrgeService();
    $this->tournesolService = new AnalyseTournesolService();
}

    public function analyserCereal(string $cereal): string
{
    return match (strtolower($cereal)) {
        'ble' => $this->bleService->analyser(),
        'orge' => $this->orgeService->analyser(),
        'tournesol' => $this->tournesolService->analyser(),
        default => throw new \InvalidArgumentException(
            sprintf('Aucune analyse disponible pour le céréal: %s', $cereal)
        ),
    };
}
}

