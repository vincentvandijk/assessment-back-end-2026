<?php

declare(strict_types=1);

namespace App\Resident\Domain\Model;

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

    #[ORM\Column(name: 'address_id', type: 'guid')]
    private string $addressId;

    public function __construct(UuidV7 $addressId)
    {
        $this->id = (string) Uuid::v7();
        $this->addressId = (string) $addressId;
    }

    public function id(): UuidV7
    {
        return UuidV7::fromString($this->id);
    }

    public function addressId(): UuidV7
    {
        return UuidV7::fromString($this->addressId);
    }
}
