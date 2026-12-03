<?php

declare(strict_types=1);

use Symfony\Component\Dotenv\Dotenv;

// Préparation lancée par PHPUnit avant tous les tests (voir phpunit.dist.xml) :
// charge l'autoloader de Composer, puis les variables d'environnement (.env,
// complété par .env.test puisque APP_ENV=test).
require dirname(__DIR__) . '/vendor/autoload.php';

(new Dotenv())->bootEnv(dirname(__DIR__) . '/.env');

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}
