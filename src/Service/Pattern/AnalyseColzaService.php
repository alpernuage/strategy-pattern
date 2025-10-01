<?php

namespace App\Service\Pattern;

class AnalyseColzaService implements AnalyseInterface
{
    public function analyser(): string
    {
        return "Analyse du colza (IF) : Riche en glucides et protéines, idéal pour la panification.";
    }

    public function supports(string $cereal): bool
    {
        return strtolower($cereal) === 'colza';
    }
}
