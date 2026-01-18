<?php

namespace App\Entity;

use App\Repository\AbilityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AbilityRepository::class)]
class Ability
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    /**
     * @var Collection<int, CharacterCategory>
     */
    #[ORM\ManyToMany(targetEntity: CharacterCategory::class, inversedBy: 'abilities')]
    private Collection $character_category;

    /**
     * @var Collection<int, SystemAttribute>
     */
    #[ORM\ManyToMany(targetEntity: SystemAttribute::class)]
    private Collection $attributes;

    public function __construct()
    {
        $this->character_category = new ArrayCollection();
        $this->attributes = new ArrayCollection();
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
     * @return Collection<int, CharacterCategory>
     */
    public function getCharacterCategory(): Collection
    {
        return $this->character_category;
    }

    public function addCharacterCategory(CharacterCategory $characterCategory): static
    {
        if (!$this->character_category->contains($characterCategory)) {
            $this->character_category->add($characterCategory);
        }

        return $this;
    }

    public function removeCharacterCategory(CharacterCategory $characterCategory): static
    {
        $this->character_category->removeElement($characterCategory);

        return $this;
    }

    /**
     * @return Collection<int, SystemAttribute>
     */
    public function getAttributes(): Collection
    {
        return $this->attributes;
    }

    public function addAttribute(SystemAttribute $attribute): static
    {
        if (!$this->attributes->contains($attribute)) {
            $this->attributes->add($attribute);
        }

        return $this;
    }

    public function removeAttribute(SystemAttribute $attribute): static
    {
        $this->attributes->removeElement($attribute);

        return $this;
    }
}
