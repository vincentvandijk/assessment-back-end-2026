<?php

declare(strict_types=1);

namespace App\Ride\Domain\Model;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use DomainException;
use InvalidArgumentException;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

#[ORM\Entity]
#[ORM\Table(name: 'ride')]
final class Ride
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    private string $id;

    #[ORM\Column(name: 'taxi_company_id', type: 'guid')]
    private string $taxiCompanyId;

    #[ORM\Column(name: 'decision_id', type: 'guid')]
    private string $decisionId;

    #[ORM\Column(length: 16)]
    private RideStatus $status = RideStatus::Booked;

    #[ORM\Column(name: 'booked_at')]
    private DateTimeImmutable $bookedAt;

    public function __construct(
        UuidV7 $taxiCompanyId,
        UuidV7 $decisionId,
        #[ORM\Column]
        private readonly int $amount,
    ) {
        if ($amount <= 0) {
            throw new InvalidArgumentException('The ride amount must be positive.');
        }

        $this->id = (string) Uuid::v7();
        $this->taxiCompanyId = (string) $taxiCompanyId;
        $this->decisionId = (string) $decisionId;
        $this->bookedAt = new DateTimeImmutable();
    }

    public function id(): UuidV7
    {
        return UuidV7::fromString($this->id);
    }

    public function taxiCompanyId(): UuidV7
    {
        return UuidV7::fromString($this->taxiCompanyId);
    }

    public function decisionId(): UuidV7
    {
        return UuidV7::fromString($this->decisionId);
    }

    public function amount(): int
    {
        return $this->amount;
    }

    public function bookedAt(): DateTimeImmutable
    {
        return $this->bookedAt;
    }

    public function status(): RideStatus
    {
        return $this->status;
    }

    public function cancel(): void
    {
        $this->requireBooked();
        $this->status = RideStatus::Cancelled;
    }

    public function complete(): void
    {
        $this->requireBooked();
        $this->status = RideStatus::Completed;
    }

    private function requireBooked(): void
    {
        if ($this->status !== RideStatus::Booked) {
            throw new DomainException('Only a booked ride can be cancelled or completed.');
        }
    }
}
