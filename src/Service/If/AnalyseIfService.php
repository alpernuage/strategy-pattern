<?php

namespace App\Service\If;

class AnalyseIfService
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
        $cereal = strtolower($cereal);
        if ($cereal === 'ble') {
            return $this->bleService->analyser();
        } elseif ($cereal === 'orge') {
            return $this->orgeService->analyser();
        } elseif ($cereal === 'tournesol') {
            return $this->tournesolService->analyser();
        } else {
            throw new \InvalidArgumentException(
                sprintf('Aucune analyse disponible pour le céréal: %s', $cereal)
            );
        }
    }
}

