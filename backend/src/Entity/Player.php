<?php

namespace App\Entity;

use App\Repository\PlayerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlayerRepository::class)]
class Player
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'players')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $played_by = null;

    /**
     * @var Collection<int, CampaignRight>
     */
    #[ORM\ManyToMany(targetEntity: CampaignRight::class)]
    private Collection $rights;

    #[ORM\ManyToOne(inversedBy: 'players')]
    private ?Campaign $campaign = null;

    /**
     * @var Collection<int, PlaysCharacter>
     */
    #[ORM\OneToMany(targetEntity: PlaysCharacter::class, mappedBy: 'player', orphanRemoval: true)]
    private Collection $playsCharacters;

    /**
     * @var Collection<int, SessionParticipation>
     */
    #[ORM\OneToMany(targetEntity: SessionParticipation::class, mappedBy: 'player')]
    private Collection $sessionParticipations;

    public function __construct()
    {
        $this->rights = new ArrayCollection();
        $this->playsCharacters = new ArrayCollection();
        $this->sessionParticipations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlayedBy(): ?User
    {
        return $this->played_by;
    }

    public function setPlayedBy(?User $played_by): static
    {
        $this->played_by = $played_by;

        return $this;
    }

    /**
     * @return Collection<int, CampaignRight>
     */
    public function getRights(): Collection
    {
        return $this->rights;
    }

    public function addRight(CampaignRight $right): static
    {
        if (!$this->rights->contains($right)) {
            $this->rights->add($right);
        }

        return $this;
    }

    public function removeRight(CampaignRight $right): static
    {
        $this->rights->removeElement($right);

        return $this;
    }

    public function getCampaign(): ?Campaign
    {
        return $this->campaign;
    }

    public function setCampaign(?Campaign $campaign): static
    {
        $this->campaign = $campaign;

        return $this;
    }

    /**
     * @return Collection<int, PlaysCharacter>
     */
    public function getPlaysCharacters(): Collection
    {
        return $this->playsCharacters;
    }

    public function addPlaysCharacter(PlaysCharacter $playsCharacter): static
    {
        if (!$this->playsCharacters->contains($playsCharacter)) {
            $this->playsCharacters->add($playsCharacter);
            $playsCharacter->setPlayer($this);
        }

        return $this;
    }

    public function removePlaysCharacter(PlaysCharacter $playsCharacter): static
    {
        if ($this->playsCharacters->removeElement($playsCharacter)) {
            // set the owning side to null (unless already changed)
            if ($playsCharacter->getPlayer() === $this) {
                $playsCharacter->setPlayer(null);
            }
        }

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
            $sessionParticipation->setPlayer($this);
        }

        return $this;
    }

    public function removeSessionParticipation(SessionParticipation $sessionParticipation): static
    {
        if ($this->sessionParticipations->removeElement($sessionParticipation)) {
            // set the owning side to null (unless already changed)
            if ($sessionParticipation->getPlayer() === $this) {
                $sessionParticipation->setPlayer(null);
            }
        }

        return $this;
    }
}
