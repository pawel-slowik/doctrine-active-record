<?php

declare(strict_types=1);

namespace PawelSlowik\DoctrineActiveRecord;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "posts")]
class Post extends ActiveRecord
{
    #[ORM\Id]
    #[ORM\Column(type: "integer")]
    #[ORM\GeneratedValue]
    private int $id;

    #[ORM\Column(type: "string")]
    private string $subject;

    #[ORM\Column(type: "string")]
    private string $body;

    public function __construct(string $subject, string $body)
    {
        $this->subject = $subject;
        $this->body = $body;
    }

    public static function getAllSubjects(): array
    {
        $qb = self::getSqlQueryBuilder();
        return $qb->select('subject')->from('posts')->fetchAllAssociative();
    }
}
