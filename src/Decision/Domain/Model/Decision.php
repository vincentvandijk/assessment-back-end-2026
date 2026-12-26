<?php

declare(strict_types=1);

namespace App\Decision\Domain\Model;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use InvalidArgumentException;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

#[ORM\Entity]
#[ORM\Table(name: 'decision')]
final class Decision
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    private string $id;

    #[ORM\Column(name: 'resident_id', type: 'guid')]
    private string $residentId;

    public function __construct(
        UuidV7 $residentId,
        #[ORM\Column(name: 'annual_budget')]
        private readonly int $annualBudget,
        #[ORM\Column(name: 'created_at')]
        private readonly DateTimeImmutable $createdAt,
        #[ORM\Column(name: 'expires_at')]
        private readonly DateTimeImmutable $expiresAt,
        #[ORM\Column(name: 'stopped_at', nullable: true)]
        private readonly ?DateTimeImmutable $stoppedAt = null,
    ) {
        if ($annualBudget <= 0) {
            throw new InvalidArgumentException('The budget must be positive.');
        }

        $this->id = (string) Uuid::v7();
        $this->residentId = (string) $residentId;
    }

    public function id(): UuidV7
    {
        return UuidV7::fromString($this->id);
    }

    public function residentId(): UuidV7
    {
        return UuidV7::fromString($this->residentId);
    }

    public function annualBudget(): int
    {
        return $this->annualBudget;
    }

    public function isActiveAt(DateTimeImmutable $now): bool
    {
        return $this->createdAt <= $now
            && $this->expiresAt > $now
            && ($this->stoppedAt === null || $this->stoppedAt > $now);
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function expiresAt(): DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function stoppedAt(): ?DateTimeImmutable
    {
        return $this->stoppedAt;
    }
}
