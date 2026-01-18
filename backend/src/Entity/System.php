<?php

namespace App\Entity;

use App\Repository\SystemRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SystemRepository::class)]
class System
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $sheet_layout = null;

    /**
     * @var Collection<int, Item>
     */
    #[ORM\OneToMany(targetEntity: Item::class, mappedBy: 'system', orphanRemoval: true)]
    private Collection $items;

    /**
     * @var Collection<int, SystemAttribute>
     */
    #[ORM\OneToMany(targetEntity: SystemAttribute::class, mappedBy: 'system', orphanRemoval: true)]
    private Collection $systemAttributes;

    public function __construct()
    {
        $this->items = new ArrayCollection();
        $this->systemAttributes = new ArrayCollection();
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

    public function getSheetLayout(): ?string
    {
        return $this->sheet_layout;
    }

    public function setSheetLayout(string $sheet_layout): static
    {
        $this->sheet_layout = $sheet_layout;

        return $this;
    }

    /**
     * @return Collection<int, Item>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(Item $item): static
    {
        if (!$this->items->contains($item)) {
            $this->items->add($item);
            $item->setSystem($this);
        }

        return $this;
    }

    public function removeItem(Item $item): static
    {
        if ($this->items->removeElement($item)) {
            // set the owning side to null (unless already changed)
            if ($item->getSystem() === $this) {
                $item->setSystem(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SystemAttribute>
     */
    public function getSystemAttributes(): Collection
    {
        return $this->systemAttributes;
    }

    public function addSystemAttribute(SystemAttribute $systemAttribute): static
    {
        if (!$this->systemAttributes->contains($systemAttribute)) {
            $this->systemAttributes->add($systemAttribute);
            $systemAttribute->setSystem($this);
        }

        return $this;
    }

    public function removeSystemAttribute(SystemAttribute $systemAttribute): static
    {
        if ($this->systemAttributes->removeElement($systemAttribute)) {
            // set the owning side to null (unless already changed)
            if ($systemAttribute->getSystem() === $this) {
                $systemAttribute->setSystem(null);
            }
        }

        return $this;
    }
}
