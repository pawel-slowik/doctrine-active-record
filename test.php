<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use PawelSlowik\DoctrineActiveRecord\EntityManagerFactory;
use PawelSlowik\DoctrineActiveRecord\Post;

$post = new Post(subject: "Frist psot", body: "It works!");

$entityManager = EntityManagerFactory::create();
$entityManager->persist($post);
$entityManager->flush();
