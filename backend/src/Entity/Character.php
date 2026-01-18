<?php

namespace App\Entity;

use App\Repository\CharacterRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CharacterRepository::class)]
class Character
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    /**
     * @var Collection<int, PlaysCharacter>
     */
    #[ORM\OneToMany(targetEntity: PlaysCharacter::class, mappedBy: 'character', orphanRemoval: true)]
    private Collection $characterPlayers;

    /**
     * @var Collection<int, CharacterCategory>
     */
    #[ORM\ManyToMany(targetEntity: CharacterCategory::class, inversedBy: 'characters')]
    private Collection $character_categories;

    public function __construct()
    {
        $this->characterPlayers = new ArrayCollection();
        $this->character_categories = new ArrayCollection();
    }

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

    /**
     * @return Collection<int, PlaysCharacter>
     */
    public function getCharacterPlayers(): Collection
    {
        return $this->characterPlayers;
    }

    public function addCharacterPlayer(PlaysCharacter $characterPlayer): static
    {
        if (!$this->characterPlayers->contains($characterPlayer)) {
            $this->characterPlayers->add($characterPlayer);
            $characterPlayer->setCharacter($this);
        }

        return $this;
    }

    public function removeCharacterPlayer(PlaysCharacter $characterPlayer): static
    {
        if ($this->characterPlayers->removeElement($characterPlayer)) {
            // set the owning side to null (unless already changed)
            if ($characterPlayer->getCharacter() === $this) {
                $characterPlayer->setCharacter(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, CharacterCategory>
     */
    public function getCharacterCategories(): Collection
    {
        return $this->character_categories;
    }

    public function addCharacterCategory(CharacterCategory $characterCategory): static
    {
        if (!$this->character_categories->contains($characterCategory)) {
            $this->character_categories->add($characterCategory);
        }

        return $this;
    }

    public function removeCharacterCategory(CharacterCategory $characterCategory): static
    {
        $this->character_categories->removeElement($characterCategory);

        return $this;
    }
}
