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
final readonly class Decision
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    private string $id;

    #[ORM\Column(name: 'resident_id', type: 'guid')]
    private string $residentId;

    public function __construct(
        UuidV7 $residentId,
        #[ORM\Column]
        private int $budget,
        #[ORM\Column(name: 'created_at')]
        private DateTimeImmutable $createdAt,
        #[ORM\Column(name: 'expires_at')]
        private DateTimeImmutable $expiresAt,
        #[ORM\Column(name: 'stopped_at', nullable: true)]
        private ?DateTimeImmutable $stoppedAt = null,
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
