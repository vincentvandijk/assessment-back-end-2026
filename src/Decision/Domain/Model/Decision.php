<?php

declare(strict_types=1);

namespace App\Decision\Domain\Model;

use App\Resident\Domain\Model\Resident;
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

    public function __construct(
        #[ORM\ManyToOne(fetch: 'EAGER')]
        #[ORM\JoinColumn(name: 'resident_id', nullable: false)]
        private Resident $resident,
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
    }

    public function id(): UuidV7
    {
        return UuidV7::fromString($this->id);
    }

    public function resident(): Resident
    {
        return $this->resident;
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
