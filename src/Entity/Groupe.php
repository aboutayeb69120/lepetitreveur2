<?php

namespace App\Entity;

use App\Repository\GroupeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GroupeRepository::class)]
class Groupe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $groupename = null;

    #[ORM\Column(length: 200)]
    private ?string $childname = null;

    #[ORM\Column]
    private ?\DateTime $registerdate = null;

    /**
     * @var Collection<int, child>
     */
    #[ORM\OneToMany(targetEntity: child::class, mappedBy: 'groupe')]
    private Collection $relation;

    public function __construct()
    {
        $this->relation = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGroupename(): ?string
    {
        return $this->groupename;
    }

    public function setGroupename(string $groupename): static
    {
        $this->groupename = $groupename;

        return $this;
    }

    public function getChildname(): ?string
    {
        return $this->childname;
    }

    public function setChildname(string $childname): static
    {
        $this->childname = $childname;

        return $this;
    }

    public function getRegisterdate(): ?\DateTime
    {
        return $this->registerdate;
    }

    public function setRegisterdate(\DateTime $registerdate): static
    {
        $this->registerdate = $registerdate;

        return $this;
    }

    /**
     * @return Collection<int, child>
     */
    public function getRelation(): Collection
    {
        return $this->relation;
    }

    public function addRelation(child $relation): static
    {
        if (!$this->relation->contains($relation)) {
            $this->relation->add($relation);
            $relation->setGroupe($this);
        }

        return $this;
    }

    public function removeRelation(child $relation): static
    {
        if ($this->relation->removeElement($relation)) {
            // set the owning side to null (unless already changed)
            if ($relation->getGroupe() === $this) {
                $relation->setGroupe(null);
            }
        }

        return $this;
    }
}
