<?php

namespace App\Entity;

use App\Repository\SessionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SessionRepository::class)]
class Session
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    /**
     * @var Collection<int, SessionParticipation>
     */
    #[ORM\OneToMany(targetEntity: SessionParticipation::class, mappedBy: 'session', orphanRemoval: true)]
    private Collection $sessionParticipations;

    /**
     * @var Collection<int, SessionMessage>
     */
    #[ORM\OneToMany(targetEntity: SessionMessage::class, mappedBy: 'session', orphanRemoval: true)]
    private Collection $sessionMessages;

    /**
     * @var Collection<int, SessionAction>
     */
    #[ORM\OneToMany(targetEntity: SessionAction::class, mappedBy: 'session', orphanRemoval: true)]
    private Collection $sessionActions;

    public function __construct()
    {
        $this->sessionParticipations = new ArrayCollection();
        $this->sessionMessages = new ArrayCollection();
        $this->sessionActions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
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

    /**
     * @return Collection<int, SessionParticipation>
     */
    public function getSessionParticipations(): Collection
    {
        return $this->sessionParticipations;
    }

    public function addSessionParticipation(SessionParticipation $sessionParticipation): static
    {
        if (!$this->sessionParticipations->contains($sessionParticipation)) {
            $this->sessionParticipations->add($sessionParticipation);
            $sessionParticipation->setSession($this);
        }

        return $this;
    }

    public function removeSessionParticipation(SessionParticipation $sessionParticipation): static
    {
        if ($this->sessionParticipations->removeElement($sessionParticipation)) {
            // set the owning side to null (unless already changed)
            if ($sessionParticipation->getSession() === $this) {
                $sessionParticipation->setSession(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SessionMessage>
     */
    public function getSessionMessages(): Collection
    {
        return $this->sessionMessages;
    }

    public function addSessionMessage(SessionMessage $sessionMessage): static
    {
        if (!$this->sessionMessages->contains($sessionMessage)) {
            $this->sessionMessages->add($sessionMessage);
            $sessionMessage->setSession($this);
        }

        return $this;
    }

    public function removeSessionMessage(SessionMessage $sessionMessage): static
    {
        if ($this->sessionMessages->removeElement($sessionMessage)) {
            // set the owning side to null (unless already changed)
            if ($sessionMessage->getSession() === $this) {
                $sessionMessage->setSession(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SessionAction>
     */
    public function getSessionActions(): Collection
    {
        return $this->sessionActions;
    }

    public function addSessionAction(SessionAction $sessionAction): static
    {
        if (!$this->sessionActions->contains($sessionAction)) {
            $this->sessionActions->add($sessionAction);
            $sessionAction->setSession($this);
        }

        return $this;
    }

    public function removeSessionAction(SessionAction $sessionAction): static
    {
        if ($this->sessionActions->removeElement($sessionAction)) {
            // set the owning side to null (unless already changed)
            if ($sessionAction->getSession() === $this) {
                $sessionAction->setSession(null);
            }
        }

        return $this;
    }
}
