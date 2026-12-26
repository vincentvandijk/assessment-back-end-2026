<?php

declare(strict_types=1);

namespace App\PeriodMondays\Presentation\Console\Command;

use App\Shared\Presentation\Console\AbstractCommand;
use DateInterval;
use DatePeriod;
use DateTimeImmutable;
use Generator;
use InvalidArgumentException;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

use function sprintf;
use function trim;

#[AsCommand(
    name: 'app:period-mondays:print',
    description: 'Prints all complete Monday-to-Sunday weeks within a date range.',
)]
final class PeriodMondaysCommand extends AbstractCommand
{
    public function __invoke(
        SymfonyStyle $io,
        #[Argument(description: 'The start date of the period (YYYY-MM-DD).')]
        ?string $startDate = null,
        #[Argument(description: 'The end date (YYYY-MM-DD) must be later than the start date.')]
        ?string $endDate = null,
    ): int {
        try {
            $start = $this->resolveArgument(
                $io,
                $startDate,
                'What is the start date (YYYY-MM-DD)?',
                fn (?string $answer): DateTimeImmutable => $this->validateDate($answer, 'start'),
            );

            if ($start === null) {
                throw new InvalidArgumentException('Both start-date and end-date are required.');
            }

            $end = $this->resolveArgument(
                $io,
                $endDate,
                sprintf('What is the end date (YYYY-MM-DD)? Enter a date after %s.', $start->format('Y-m-d')),
                fn (?string $answer): DateTimeImmutable => $this->validateDate($answer, 'end'),
            );
        } catch (InvalidArgumentException $exception) {
            $io->error($exception->getMessage());

            return Command::INVALID;
        }

        if ($end === null) {
            $io->error('Both start-date and end-date are required.');

            return Command::INVALID;
        }

        if ($end <= $start) {
            $io->error('The end date must be later than the start date.');

            return Command::INVALID;
        }

        $io->writeln(sprintf('Start date: %s', $start->format('Y-m-d')));
        $io->writeln(sprintf('End date: %s', $end->format('Y-m-d')));
        $io->newLine();

        $hasCompleteWeek = false;
        foreach ($this->getCompleteWeeks($start, $end) as [$monday, $sunday]) {
            $hasCompleteWeek = true;

            $io->writeln(sprintf('Week %s', $monday->format('o-W'))); // ISO year and week.
            $io->listing([
                sprintf('Monday: %s', $monday->format('Y-m-d')),
                sprintf('Sunday: %s', $sunday->format('Y-m-d')),
            ]);
        }

        if (!$hasCompleteWeek) {
            $io->writeln('No complete weeks found in the specified period.');
        }

        return Command::SUCCESS;
    }

    /** @return Generator<int, array{DateTimeImmutable, DateTimeImmutable}> */
    private function getCompleteWeeks(DateTimeImmutable $start, DateTimeImmutable $end): Generator
    {
        foreach ($this->createWeeklyPeriod($start, $end) as $week) {
            $monday = $week->modify('Monday this week');
            $sunday = $week->modify('Sunday this week');

            if ($monday >= $start && $sunday <= $end) {
                yield [$monday, $sunday];
            }
        }
    }

    /**
     * Steps forward from the start date in weekly intervals, including the end date when it falls on the same weekday.
     *
     * The ISO 8601 interval is fixed and valid.
     *
     * @return DatePeriod<DateTimeImmutable, DateTimeImmutable, null>
     * @noinspection PhpUnhandledExceptionInspection
     * @noinspection PhpDocMissingThrowsInspection
     */
    private function createWeeklyPeriod(DateTimeImmutable $start, DateTimeImmutable $end): DatePeriod
    {
        return new DatePeriod($start, new DateInterval('P1W'), $end, DatePeriod::INCLUDE_END_DATE);
    }

    private function validateDate(?string $value, string $label): DateTimeImmutable
    {
        $value = trim($value ?? '');
        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value,
        ); // Reset the time to midnight so comparisons use calendar dates only.

        if ($date === false || $date->format('Y-m-d') !== $value) {
            throw new InvalidArgumentException(sprintf('Enter a valid %s date in YYYY-MM-DD format.', $label));
        }

        return $date;
    }
}
