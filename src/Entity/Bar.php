<?php

namespace App\Entity;

use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\JoinColumn;
use Doctrine\ORM\Mapping\ManyToOne;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints\NotBlank;

#[Entity]
class Bar
{
    #[Column(type: UuidType::NAME), Id]
    private Uuid $id;
    #[ManyToOne(targetEntity: Foo::class, inversedBy: 'bars')]
    #[JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[NotBlank]
    private ?Foo $foo = null;
    #[Column(type: 'text', nullable: true)]
    private ?string $denyReason = null;
    #[Column]
    private bool $cancelSub = false;
    #[Column]
    #[NotBlank]
    private ?string $baz = '';

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getFoo(): ?Foo
    {
        return $this->foo;
    }

    public function setFoo(?Foo $foo): void
    {
        $this->foo = $foo;
    }

    public function getDenyReason(): ?string
    {
        return $this->denyReason;
    }

    public function setDenyReason(?string $denyReason): void
    {
        $this->denyReason = $denyReason;
    }

    public function isCancelSub(): bool
    {
        return $this->cancelSub;
    }

    public function setCancelSub(bool $cancelSub): void
    {
        $this->cancelSub = $cancelSub;
    }

    public function getBaz(): ?string
    {
        return $this->baz;
    }

    public function setBaz(?string $baz): void
    {
        $this->baz = $baz;
    }
}
