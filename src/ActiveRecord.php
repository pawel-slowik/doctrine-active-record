<?php

declare(strict_types=1);

namespace PawelSlowik\DoctrineActiveRecord;

use Doctrine\DBAL\Query\QueryBuilder;
use Doctrine\ORM\EntityManager;
use PawelSlowik\DoctrineActiveRecord\EntityManagerFactory;

abstract class ActiveRecord
{
    protected static EntityManager|null $entityManager = null;

    protected static function getEntityManager(): EntityManager
    {
        if (self::$entityManager === null) {
            self::$entityManager = EntityManagerFactory::create();
        }
        return self::$entityManager;
    }

    protected static function getSqlQueryBuilder(): QueryBuilder
    {
        return self::getEntityManager()->getConnection()->createQueryBuilder();
    }

    public function save(): void
    {
        $this->getEntityManager()->persist($this);
        $this->getEntityManager()->flush();
    }
}
