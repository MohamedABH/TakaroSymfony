<?php

namespace App\Entity;

use App\Repository\SessionActionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SessionActionRepository::class)]
class SessionAction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $reverse = null;

    #[ORM\ManyToOne(inversedBy: 'sessionActions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Session $session = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?SessionMessage $automatic_message = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReverse(): ?string
    {
        return $this->reverse;
    }

    public function setReverse(string $reverse): static
    {
        $this->reverse = $reverse;

        return $this;
    }

    public function getSession(): ?Session
    {
        return $this->session;
    }

    public function setSession(?Session $session): static
    {
        $this->session = $session;

        return $this;
    }

    public function getAutomaticMessage(): ?SessionMessage
    {
        return $this->automatic_message;
    }

    public function setAutomaticMessage(?SessionMessage $automatic_message): static
    {
        $this->automatic_message = $automatic_message;

        return $this;
    }
}
