<?php

declare(strict_types=1);

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

/**
 * NOYAU SYMFONY : le point de départ de l'application.
 *
 * Fichier fourni par Symfony : MicroKernelTrait charge automatiquement
 * config/packages/*.yaml, config/services.yaml et les routes. On n'y touche
 * presque jamais.
 *
 * Hors couches Deptrac (comme les migrations) : c'est de la plomberie
 * Symfony, pas du code métier.
 */
class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    /**
     * @return list<string> An array of allowed values for APP_ENV
     */
    private function getAllowedEnvs(): array
    {
        return ['prod', 'dev', 'test'];
    }
}
