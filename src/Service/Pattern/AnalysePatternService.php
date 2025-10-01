<?php

namespace App\Service\Pattern;

use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

class AnalysePatternService
{
    public function __construct(
        #[AutowireIterator('app.analyse')]
        private readonly iterable $analyseServices
    ) {
    }

    public function analyserCereal(string $cereal): string
    {
        foreach ($this->analyseServices as $analyseService) {
            if ($analyseService->supports($cereal)) {
                return $analyseService->analyser();
            }
        }

        throw new \InvalidArgumentException(
            sprintf('Aucune analyse disponible pour la céréale: %s', $cereal)
        );
    }
}

