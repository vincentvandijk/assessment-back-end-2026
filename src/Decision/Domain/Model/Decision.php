<?php

declare(strict_types=1);

namespace App\Decision\Domain\Model;

use App\Decision\Domain\Exception\InsufficientBudget;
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

    #[ORM\Column(name: 'committed_budget', options: ['default' => 0])]
    private int $committedBudget = 0;

    public function __construct(
        UuidV7 $residentId,
        #[ORM\Column]
        private readonly int $budget,
        #[ORM\Column(name: 'created_at')]
        private readonly DateTimeImmutable $createdAt,
        #[ORM\Column(name: 'expires_at')]
        private readonly DateTimeImmutable $expiresAt,
        #[ORM\Column(name: 'stopped_at', nullable: true)]
        private readonly ?DateTimeImmutable $stoppedAt = null,
    ) {
        if ($budget <= 0) {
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

    public function budget(): int
    {
        return $this->budget;
    }

    public function reserveBudget(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('The reservation must be positive.');
        }

        if ($amount > $this->availableBudget()) {
            throw new InsufficientBudget();
        }

        $this->committedBudget += $amount;
    }

    public function releaseBudget(int $amount): void
    {
        if ($amount <= 0 || $amount > $this->committedBudget) {
            throw new InvalidArgumentException('The release must be positive and cannot exceed the committed budget.');
        }

        $this->committedBudget -= $amount;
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

    private function availableBudget(): int
    {
        return $this->budget - $this->committedBudget;
    }
}
