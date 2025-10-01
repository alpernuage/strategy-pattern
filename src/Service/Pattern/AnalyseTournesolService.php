<?php

namespace App\Service\Pattern;

class AnalyseTournesolService implements AnalyseInterface
{
    public function analyser(): string
    {
        return "Analyse du tournesol (IF) : Très riche en huile et vitamine E, parfait pour la production d'huile alimentaire.";
    }

    public function supports(string $cereal): bool
    {
        return strtolower($cereal) === 'tournesol';
    }
}
