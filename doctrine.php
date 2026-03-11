<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Doctrine\ORM\Tools\Console\ConsoleRunner;
use Doctrine\ORM\Tools\Console\EntityManagerProvider\SingleManagerProvider;
use PawelSlowik\DoctrineActiveRecord\EntityManagerFactory;

$entityManager = EntityManagerFactory::create();

ConsoleRunner::run(new SingleManagerProvider($entityManager));
