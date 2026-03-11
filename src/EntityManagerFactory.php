<?php

declare(strict_types=1);

namespace PawelSlowik\DoctrineActiveRecord;

use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Tools\DsnParser;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use Doctrine\ORM\ORMSetup;

class EntityManagerFactory
{
    public static function create(): EntityManager
    {
        $metadataConfig = ORMSetup::createConfiguration(true);
        $metadataConfig->setMetadataDriverImpl(new AttributeDriver([__DIR__]));
        $driverMap = [
            'mysql' => 'pdo_mysql',
        ];
        return new EntityManager(
            DriverManager::getConnection(
                new DsnParser($driverMap)->parse((string) getenv('DB_URL'))
            ),
            $metadataConfig,
        );
    }
}
