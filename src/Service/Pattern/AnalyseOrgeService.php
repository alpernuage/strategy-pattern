<?php

namespace App\Service\Pattern;

class AnalyseOrgeService implements AnalyseInterface
{
    public function analyser(): string
    {
        return "Analyse de l'orge (IF) : Excellente source de fibres, utilisée pour le malt et l'alimentation animale.";
    }

    public function supports(string $cereal): bool
    {
        return strtolower($cereal) === 'orge';
    }
}
