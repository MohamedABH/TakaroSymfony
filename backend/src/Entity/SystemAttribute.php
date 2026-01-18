<?php

namespace App\Entity;

use App\Repository\SystemAttributeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SystemAttributeRepository::class)]
class SystemAttribute
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $possible_values = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?ValueType $value_type = null;

    #[ORM\ManyToOne(inversedBy: 'systemAttributes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?System $system = null;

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

    public function getPossibleValues(): ?string
    {
        return $this->possible_values;
    }

    public function setPossibleValues(string $possible_values): static
    {
        $this->possible_values = $possible_values;

        return $this;
    }

    public function getValueType(): ?ValueType
    {
        return $this->value_type;
    }

    public function setValueType(?ValueType $value_type): static
    {
        $this->value_type = $value_type;

        return $this;
    }

    public function getSystem(): ?System
    {
        return $this->system;
    }

    public function setSystem(?System $system): static
    {
        $this->system = $system;

        return $this;
    }
}
