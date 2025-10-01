<?php

namespace App\Service\Pattern;

class AnalyseBleService implements AnalyseInterface
{
    public function analyser(): string
    {
        return "Analyse du blé (IF) : Riche en glucides et protéines, idéal pour la panification.";
    }

    public function supports(string $cereal): bool
    {
        return strtolower($cereal) === 'ble';
    }
}
