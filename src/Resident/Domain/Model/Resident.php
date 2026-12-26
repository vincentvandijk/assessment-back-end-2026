<?php

declare(strict_types=1);

namespace App\Resident\Domain\Model;

use App\Geography\Domain\Model\Address;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

#[ORM\Entity]
#[ORM\Table(name: 'resident')]
final readonly class Resident
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    private string $id;

    public function __construct(
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(name: 'address_id', nullable: false)]
        private Address $address,
    ) {
        $this->id = (string) Uuid::v7();
    }

    public function id(): UuidV7
    {
        return UuidV7::fromString($this->id);
    }

    public function address(): Address
    {
        return $this->address;
    }
}
