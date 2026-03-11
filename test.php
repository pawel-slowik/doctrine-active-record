<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use PawelSlowik\DoctrineActiveRecord\EntityManagerFactory;
use PawelSlowik\DoctrineActiveRecord\Post;

$post1 = new Post(subject: "Frist psot", body: "It works!");
$post2 = new Post(subject: "Behold!", body: "I have implemented Active Record using Doctrine.");

$post1->save();
$post2->save();

var_dump(Post::getAllSubjects());
