<?php

namespace App\Entity;

use App\Repository\SessionStatusRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SessionStatusRepository::class)]
class SessionStatus
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, SessionStatusValue>
     */
    #[ORM\OneToMany(targetEntity: SessionStatusValue::class, mappedBy: 'session_status', orphanRemoval: true)]
    private Collection $sessionStatusValues;

    public function __construct()
    {
        $this->sessionStatusValues = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, SessionStatusValue>
     */
    public function getSessionStatusValues(): Collection
    {
        return $this->sessionStatusValues;
    }

    public function addSessionStatusValue(SessionStatusValue $sessionStatusValue): static
    {
        if (!$this->sessionStatusValues->contains($sessionStatusValue)) {
            $this->sessionStatusValues->add($sessionStatusValue);
            $sessionStatusValue->setSessionStatus($this);
        }

        return $this;
    }

    public function removeSessionStatusValue(SessionStatusValue $sessionStatusValue): static
    {
        if ($this->sessionStatusValues->removeElement($sessionStatusValue)) {
            // set the owning side to null (unless already changed)
            if ($sessionStatusValue->getSessionStatus() === $this) {
                $sessionStatusValue->setSessionStatus(null);
            }
        }

        return $this;
    }
}
