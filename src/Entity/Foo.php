<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\OneToMany;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints\Valid;

#[Entity]
class Foo
{
    #[Column(type: UuidType::NAME), Id]
    private Uuid $id;
    #[Valid]
    #[OneToMany(targetEntity: Bar::class, mappedBy: 'foo', cascade: ['persist', 'remove'], fetch: 'EAGER', orphanRemoval: true)]
    private Collection $bars;

    public function __construct()
    {
        $this->id = Uuid::v7();
        $this->bars = new ArrayCollection();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getBars(): Collection
    {
        return $this->bars;
    }

    public function setBars(Collection $bars): void
    {
        $this->bars = $bars;
    }

    public function addBar(Bar $bar): self
    {
        if (!$this->bars->contains($bar)) {
            $bar->setFoo($this);
            $this->bars->add($bar);
        }

        return $this;
    }

    public function removeBar(Bar $bar): self
    {
        if ($this->bars->contains($bar)) {
            $this->bars->removeElement($bar);
        }

        return $this;
    }
}
