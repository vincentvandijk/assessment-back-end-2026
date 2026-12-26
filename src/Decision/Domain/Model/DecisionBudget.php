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
#[ORM\Table(name: 'decision_budget')]
#[ORM\UniqueConstraint(name: 'UNIQ_DECISION_BUDGET_YEAR', columns: ['decision_id', 'year'])]
final class DecisionBudget
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    private string $id;

    #[ORM\Column]
    private readonly int $year;

    #[ORM\Column]
    private readonly int $budget;

    #[ORM\Column(name: 'committed_budget', options: ['default' => 0])]
    private int $committedBudget = 0;

    public function __construct(
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(name: 'decision_id', nullable: false)]
        private readonly Decision $decision,
        DateTimeImmutable $at,
    ) {
        if (!$decision->isActiveAt($at)) {
            throw new InvalidArgumentException('Only active decisions can receive a budget.');
        }

        $this->id = (string) Uuid::v7();
        $this->year = (int) $at->format('Y');
        $this->budget = $decision->annualBudget();
    }

    public function id(): UuidV7
    {
        return UuidV7::fromString($this->id);
    }

    public function decision(): Decision
    {
        return $this->decision;
    }

    public function year(): int
    {
        return $this->year;
    }

    public function budget(): int
    {
        return $this->budget;
    }

    public function availableBudget(): int
    {
        return $this->budget - $this->committedBudget;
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
}
