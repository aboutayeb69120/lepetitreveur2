<?php


namespace App\Entity;

use App\Repository\ActivitiesRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ActivitiesRepository::class)]
class Activities
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private ?string $nameofactivity = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descriptionoftheactivity = null;

    #[ORM\Column]
    private ?\DateTime $activitydate = null;

    #[ORM\ManyToOne(inversedBy: 'activities')]
    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameofactivity(): ?string
    {
        return $this->nameofactivity;
    }

    public function setNameofactivity(string $nameofactivity): static
    {
        $this->nameofactivity = $nameofactivity;
        return $this;
    }

    public function getDescriptionoftheactivity(): ?string
    {
        return $this->descriptionoftheactivity;
    }

    public function setDescriptionoftheactivity(string $descriptionoftheactivity): static
    {
        $this->descriptionoftheactivity = $descriptionoftheactivity;
        return $this;
    }

    public function getActivitydate(): ?\DateTime
    {
        return $this->activitydate;
    }

    public function setActivitydate(\DateTime $activitydate): static
    {
        $this->activitydate = $activitydate;
        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
        return $this;
    }
}
