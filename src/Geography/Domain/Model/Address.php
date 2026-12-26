<?php

declare(strict_types=1);

namespace App\Geography\Domain\Model;

use Doctrine\ORM\Mapping as ORM;
use InvalidArgumentException;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

#[ORM\Entity]
#[ORM\Table(name: 'address')]
final readonly class Address
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    private string $id;

    public function __construct(
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(name: 'zone_id', nullable: false)]
        private Zone $zone,
        #[ORM\Column]
        private string $street,
        #[ORM\Column(name: 'house_number')]
        private int $houseNumber,
        #[ORM\Column(name: 'postal_code')]
        private string $postalCode,
        #[ORM\Column(name: 'house_number_addition', nullable: true)]
        private ?string $houseNumberAddition = null,
    ) {
        if ($houseNumber < 1) {
            throw new InvalidArgumentException('House number must be positive.');
        }

        $this->id = (string) Uuid::v7();
    }

    public function id(): UuidV7
    {
        return UuidV7::fromString($this->id);
    }

    public function street(): string
    {
        return $this->street;
    }

    public function houseNumber(): int
    {
        return $this->houseNumber;
    }

    public function postalCode(): string
    {
        return $this->postalCode;
    }

    public function houseNumberAddition(): ?string
    {
        return $this->houseNumberAddition;
    }

    public function zone(): Zone
    {
        return $this->zone;
    }
}
