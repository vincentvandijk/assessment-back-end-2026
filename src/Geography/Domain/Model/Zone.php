<?php

declare(strict_types=1);

namespace App\Geography\Domain\Model;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

#[ORM\Entity]
#[ORM\Table(name: 'zone')]
final readonly class Zone
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    private string $id;

    #[ORM\Column(name: 'taxi_company_id', type: 'guid', nullable: true)]
    private ?string $taxiCompanyId;

    public function __construct(
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(name: 'city_id', nullable: false)]
        private City $city,
        #[ORM\Column]
        private string $name,
        ?UuidV7 $taxiCompanyId = null,
    ) {
        $this->id = (string) Uuid::v7();
        $this->taxiCompanyId = $taxiCompanyId?->toRfc4122();
    }

    public function id(): UuidV7
    {
        return UuidV7::fromString($this->id);
    }

    public function taxiCompanyId(): ?UuidV7
    {
        return $this->taxiCompanyId === null ? null : UuidV7::fromString($this->taxiCompanyId);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function city(): City
    {
        return $this->city;
    }
}
