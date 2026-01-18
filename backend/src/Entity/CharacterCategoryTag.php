<?php

namespace App\Entity;

use App\Repository\CharacterCategoryTagRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CharacterCategoryTagRepository::class)]
class CharacterCategoryTag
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
    #[ORM\ManyToMany(targetEntity: CharacterCategory::class, mappedBy: 'tags')]
    private Collection $characterCategories;

    public function __construct()
    {
        $this->characterCategories = new ArrayCollection();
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
    public function getCharacterCategories(): Collection
    {
        return $this->characterCategories;
    }

    public function addCharacterCategory(CharacterCategory $characterCategory): static
    {
        if (!$this->characterCategories->contains($characterCategory)) {
            $this->characterCategories->add($characterCategory);
            $characterCategory->addTag($this);
        }

        return $this;
    }

    public function removeCharacterCategory(CharacterCategory $characterCategory): static
    {
        if ($this->characterCategories->removeElement($characterCategory)) {
            $characterCategory->removeTag($this);
        }

        return $this;
    }
}
