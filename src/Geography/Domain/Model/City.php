<?php

declare(strict_types=1);

namespace App\Geography\Domain\Model;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

#[ORM\Entity]
#[ORM\Table(name: 'city')]
final readonly class City
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    private string $id;

    public function __construct(
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(name: 'municipality_id', nullable: false)]
        private Municipality $municipality,
        #[ORM\Column]
        private string $name,
    ) {
        $this->id = (string) Uuid::v7();
    }

    public function id(): UuidV7
    {
        return UuidV7::fromString($this->id);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function municipality(): Municipality
    {
        return $this->municipality;
    }
}
