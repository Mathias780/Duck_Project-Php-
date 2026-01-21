<?php

namespace App\Entity;

use App\Repository\RubberDuckRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RubberDuckRepository::class)]
class RubberDuck
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $color = null;

    #[ORM\Column(length: 255)]
    private ?string $materials = null;

    #[ORM\Column(length: 255)]
    private ?string $lenght = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(string $color): static
    {
        $this->color = $color;

        return $this;
    }

    public function getMaterials(): ?string
    {
        return $this->materials;
    }

    public function setMaterials(string $materials): static
    {
        $this->materials = $materials;

        return $this;
    }

    public function getLenght(): ?string
    {
        return $this->lenght;
    }

    public function setLenght(string $lenght): static
    {
        $this->lenght = $lenght;

        return $this;
    }
}
