<?php

namespace App\Entity;

use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\QueryParameter;
use App\Repository\BookRepository;
use Doctrine\ORM\Mapping as ORM;

#[GetCollection(parameters: [
    new QueryParameter(key: 'id_numeric', property: 'id', filter: 'book.numeric_filter'),
    new QueryParameter(key: 'id_range', property: 'id', filter: 'book.range_filter'),
])]
#[ORM\Entity(repositoryClass: BookRepository::class)]
class Book
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }
}
