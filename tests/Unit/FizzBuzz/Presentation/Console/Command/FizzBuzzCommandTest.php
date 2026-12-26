<?php

declare(strict_types=1);

namespace App\Tests\Unit\FizzBuzz\Presentation\Console\Command;

use App\FizzBuzz\Presentation\Console\Command\FizzBuzzCommand;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class FizzBuzzCommandTest extends TestCase
{
    private CommandTester $tester;

    protected function setUp(): void
    {
        $this->tester = new CommandTester(new FizzBuzzCommand());
    }

    public function testPrintsEveryStepInTheInclusiveRange(): void
    {
        $result = $this->tester->run(['from' => '9', 'to' => '15']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertSame(
            "From: 9\n"
            . "To: 15\n\n"
            . "Step 9: Fizz\n"
            . "Step 10: Buzz\n"
            . "Step 11: \n"
            . "Step 12: Fizz\n"
            . "Step 13: \n"
            . "Step 14: \n"
            . "Step 15: FizzBuzz\n",
            $result->getDisplay(),
        );
    }

    public function testNonInteractiveModeUsesDefaultBoundsWithoutPrompting(): void
    {
        $result = $this->tester->run(interactive: false);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringStartsWith("From: 1\nTo: 25\n\n", $result->getDisplay());
        self::assertStringEndsWith("Step 25: Buzz\n", $result->getDisplay());
    }

    public function testEmptyAnswersUseDefaultBounds(): void
    {
        $result = $this->tester->run(interactiveInputs: ['', '']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringContainsString('What is the first step', $result->getDisplay());
        self::assertStringContainsString('What is the last step', $result->getDisplay());
        self::assertStringContainsString("From: 1\nTo: 25\n\n", $result->getDisplay());
        self::assertStringEndsWith("Step 25: Buzz\n", $result->getDisplay());
    }

    public function testLastStepPromptSuggestsAValidDefaultWhenStartingAbove25(): void
    {
        $result = $this->tester->run(['from' => '30'], interactiveInputs: ['']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringContainsString('Enter a whole number greater than 30.', $result->getDisplay());
        self::assertStringContainsString("From: 30\nTo: 31\n\n", $result->getDisplay());
    }

    public function testRetriesInvalidAnswerForMissingLastStep(): void
    {
        $result = $this->tester->run(['from' => '4'], interactiveInputs: ['0', '5']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringNotContainsString('What is the first step', $result->getDisplay());
        self::assertStringContainsString('Please enter a positive whole number.', $result->getDisplay());
        self::assertStringContainsString("From: 4\nTo: 5\n\n", $result->getDisplay());
    }

    #[DataProvider('invalidRanges')]
    public function testRejectsNonIncreasingRange(string $from, string $to): void
    {
        $result = $this->tester->run(['from' => $from, 'to' => $to]);

        self::assertSame(Command::INVALID, $result->statusCode);
        self::assertStringContainsString(
            "The last step ($to) must be greater than the first step ($from).",
            $result->getDisplay(),
        );
        self::assertStringNotContainsString('Step ', $result->getDisplay());
    }

    /** @return iterable<string, array{string, string}> */
    public static function invalidRanges(): iterable
    {
        yield 'equal bounds' => ['3', '3'];
        yield 'descending bounds' => ['5', '2'];
    }

    #[DataProvider('invalidArguments')]
    public function testRejectsInvalidArgument(string $from, string $to): void
    {
        $result = $this->tester->run(['from' => $from, 'to' => $to]);

        self::assertSame(Command::INVALID, $result->statusCode);
        self::assertStringContainsString('Please enter a positive whole number.', $result->getDisplay());
        self::assertStringNotContainsString('Step ', $result->getDisplay());
    }

    /** @return iterable<string, array{string, string}> */
    public static function invalidArguments(): iterable
    {
        yield 'zero' => ['0', '5'];
        yield 'negative' => ['1', '-2'];
        yield 'fraction' => ['1.5', '5'];
        yield 'text' => ['1', 'abc'];
    }
}
