<?php

declare(strict_types=1);

namespace App\Decision\Presentation\Console\Command;

use App\Decision\Application\InitializeAnnualBudgets\InitializeAnnualBudgetsCommand;
use App\Decision\Application\InitializeAnnualBudgets\InitializeAnnualBudgetsHandler;
use DateTimeImmutable;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

use function sprintf;

#[AsCommand(
    name: 'app:decision:initialize-annual-budgets',
    description: 'Create missing budgets for active decisions for the current calendar year.',
)]
final readonly class InitializeAnnualBudgetsConsoleCommand
{
    public function __construct(private InitializeAnnualBudgetsHandler $handler)
    {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $count = ($this->handler)(new InitializeAnnualBudgetsCommand(new DateTimeImmutable()));
        $io->success(sprintf('Decision budgets initialized: %d', $count));

        return Command::SUCCESS;
    }
}
