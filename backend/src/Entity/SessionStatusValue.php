<?php

namespace App\Entity;

use App\Repository\SessionStatusValueRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SessionStatusValueRepository::class)]
class SessionStatusValue
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?SystemAttribute $attribute = null;

    #[ORM\ManyToOne(inversedBy: 'sessionStatusValues')]
    #[ORM\JoinColumn(nullable: false)]
    private ?SessionStatus $session_status = null;

    #[ORM\Column(length: 255)]
    private ?string $current_value = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAttribute(): ?SystemAttribute
    {
        return $this->attribute;
    }

    public function setAttribute(?SystemAttribute $attribute): static
    {
        $this->attribute = $attribute;

        return $this;
    }

    public function getSessionStatus(): ?SessionStatus
    {
        return $this->session_status;
    }

    public function setSessionStatus(?SessionStatus $session_status): static
    {
        $this->session_status = $session_status;

        return $this;
    }

    public function getCurrentValue(): ?string
    {
        return $this->current_value;
    }

    public function setCurrentValue(string $current_value): static
    {
        $this->current_value = $current_value;

        return $this;
    }
}
