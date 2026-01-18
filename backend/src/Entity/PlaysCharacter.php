<?php

namespace App\Entity;

use App\Repository\PlaysCharacterRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlaysCharacterRepository::class)]
class PlaysCharacter
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'playsCharacters')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Player $player = null;

    /**
     * @var Collection<int, CharacterRight>
     */
    #[ORM\ManyToMany(targetEntity: CharacterRight::class)]
    private Collection $rights;

    #[ORM\ManyToOne(inversedBy: 'characterPlayers')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Character $character = null;

    public function __construct()
    {
        $this->rights = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlayer(): ?Player
    {
        return $this->player;
    }

    public function setPlayer(?Player $player): static
    {
        $this->player = $player;

        return $this;
    }

    /**
     * @return Collection<int, CharacterRight>
     */
    public function getRights(): Collection
    {
        return $this->rights;
    }

    public function addRight(CharacterRight $right): static
    {
        if (!$this->rights->contains($right)) {
            $this->rights->add($right);
        }

        return $this;
    }

    public function removeRight(CharacterRight $right): static
    {
        $this->rights->removeElement($right);

        return $this;
    }

    public function getCharacter(): ?Character
    {
        return $this->character;
    }

    public function setCharacter(?Character $character): static
    {
        $this->character = $character;

        return $this;
    }
}
