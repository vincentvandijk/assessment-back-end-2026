<?php

declare(strict_types=1);

namespace App\Tests\Unit\PeriodMondays\Presentation\Console\Command;

use App\PeriodMondays\Presentation\Console\Command\PeriodMondaysCommand;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class PeriodMondaysCommandTest extends TestCase
{
    private CommandTester $tester;

    protected function setUp(): void
    {
        $this->tester = new CommandTester(new PeriodMondaysCommand());
    }

    public function testPrintsOnlyCompleteWeeksWhenBothBoundariesArePartial(): void
    {
        $result = $this->tester->run(['start-date' => '2026-01-01', 'end-date' => '2026-01-31']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertSame(
            "Start date: 2026-01-01\nEnd date: 2026-01-31\n\n"
            . "Week 2026-02\n * Monday: 2026-01-05\n * Sunday: 2026-01-11\n\n"
            . "Week 2026-03\n * Monday: 2026-01-12\n * Sunday: 2026-01-18\n\n"
            . "Week 2026-04\n * Monday: 2026-01-19\n * Sunday: 2026-01-25\n\n",
            $result->getDisplay(),
        );
    }

    public function testTrimsSurroundingWhitespaceFromDates(): void
    {
        $result = $this->tester->run(['start-date' => ' 2026-01-01 ', 'end-date' => ' 2026-01-31 ']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringStartsWith("Start date: 2026-01-01\nEnd date: 2026-01-31\n\n", $result->getDisplay());
    }

    public function testIncludesExactMondayToSundayRange(): void
    {
        $result = $this->tester->run(['start-date' => '2026-01-05', 'end-date' => '2026-01-11']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertSame(
            "Start date: 2026-01-05\nEnd date: 2026-01-11\n\n"
            . "Week 2026-02\n * Monday: 2026-01-05\n * Sunday: 2026-01-11\n\n",
            $result->getDisplay(),
        );
    }

    public function testUsesIsoWeekYearForWeekStartingInDecember(): void
    {
        $result = $this->tester->run(['start-date' => '2025-12-29', 'end-date' => '2026-01-04']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringContainsString("Week 2026-01\n * Monday: 2025-12-29\n * Sunday: 2026-01-04", $result->getDisplay());
    }

    public function testReportsNoCompleteWeeksWhenRangeSpansTwoPartialWeeks(): void
    {
        $result = $this->tester->run(['start-date' => '2026-01-06', 'end-date' => '2026-01-17']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertSame(
            "Start date: 2026-01-06\nEnd date: 2026-01-17\n\n"
            . "No complete weeks found in the specified period.\n",
            $result->getDisplay(),
        );
    }

    #[DataProvider('blankDates')]
    public function testRejectsExplicitlyBlankDatesWithoutPrompting(string $startDate, string $endDate): void
    {
        $result = $this->tester->run(['start-date' => $startDate, 'end-date' => $endDate]);

        self::assertSame(Command::INVALID, $result->statusCode);
        self::assertStringNotContainsString('What is the', $result->getDisplay());
    }

    /** @return iterable<string, array{string, string}> */
    public static function blankDates(): iterable
    {
        yield 'empty start' => ['', '2026-01-31'];
        yield 'whitespace start' => ['   ', '2026-01-31'];
        yield 'empty end' => ['2026-01-01', ''];
        yield 'whitespace end' => ['2026-01-01', "\t"];
    }

    #[DataProvider('invalidEndDates')]
    public function testRejectsEndDateOnOrBeforeStartDate(string $endDate): void
    {
        $result = $this->tester->run(['start-date' => '2026-01-01', 'end-date' => $endDate]);

        self::assertSame(Command::INVALID, $result->statusCode);
        self::assertStringContainsString('The end date must be later than the start date.', $result->getDisplay());
        self::assertStringNotContainsString('Start date:', $result->getDisplay());
    }

    /** @return iterable<string, array{string}> */
    public static function invalidEndDates(): iterable
    {
        yield 'same day' => ['2026-01-01'];
        yield 'previous day' => ['2025-12-31'];
    }

    public function testPromptsForBothDatesAndRetriesInvalidAnswers(): void
    {
        $result = $this->tester->run(interactiveInputs: ['2026-02-30', '2026-02-01', '2026-02-28']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringContainsString('What is the start date', $result->getDisplay());
        self::assertStringContainsString('Enter a valid start date', $result->getDisplay());
        self::assertStringContainsString('What is the end date', $result->getDisplay());
    }

    public function testPromptsOnlyForMissingStartDate(): void
    {
        $result = $this->tester->run(['end-date' => '2026-01-31'], ['2026-01-01']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringContainsString('What is the start date', $result->getDisplay());
        self::assertStringNotContainsString('What is the end date', $result->getDisplay());
    }

    public function testPromptsOnlyForMissingEndDate(): void
    {
        $result = $this->tester->run(['start-date' => '2026-01-01'], ['2026-01-31']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringNotContainsString('What is the start date', $result->getDisplay());
        self::assertStringContainsString('What is the end date', $result->getDisplay());
    }

    public function testAcceptsLeapDayAsStartDate(): void
    {
        $result = $this->tester->run(['start-date' => '2024-02-29', 'end-date' => '2024-03-10']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringContainsString('Start date: 2024-02-29', $result->getDisplay());
        self::assertStringContainsString("Monday: 2024-03-04\n * Sunday: 2024-03-10", $result->getDisplay());
    }

    public function testRejectsStartDateInDayMonthYearFormat(): void
    {
        $result = $this->tester->run(['start-date' => '01-01-2026', 'end-date' => '2026-01-31']);

        self::assertSame(Command::INVALID, $result->statusCode);
        self::assertStringContainsString('Enter a valid start date in YYYY-MM-DD format.', $result->getDisplay());
    }

    public function testRejectsInvalidEndDate(): void
    {
        $result = $this->tester->run(['start-date' => '2026-02-01', 'end-date' => '2026-02-29']);

        self::assertSame(Command::INVALID, $result->statusCode);
        self::assertStringContainsString('Enter a valid end date', $result->getDisplay());
    }

    /** @param array<string, string> $arguments */
    #[DataProvider('missingDates')]
    public function testMissingDatesRequireInteraction(array $arguments): void
    {
        $result = $this->tester->run($arguments, interactive: false);

        self::assertSame(Command::INVALID, $result->statusCode);
        self::assertStringContainsString('Both start-date and end-date are required.', $result->getDisplay());
    }

    /** @return iterable<string, array{array<string, string>}> */
    public static function missingDates(): iterable
    {
        yield 'both missing' => [[]];
        yield 'missing start date' => [['end-date' => '2026-01-31']];
        yield 'missing end date' => [['start-date' => '2026-01-01']];
    }
}
