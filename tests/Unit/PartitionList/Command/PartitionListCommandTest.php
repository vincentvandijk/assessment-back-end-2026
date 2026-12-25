<?php

declare(strict_types=1);

namespace App\Tests\Unit\PartitionList\Command;

use App\PartitionList\Command\PartitionListCommand;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class PartitionListCommandTest extends TestCase
{
    private CommandTester $tester;

    protected function setUp(): void
    {
        $this->tester = new CommandTester(new PartitionListCommand());
    }

    public function testPrintsListAndPartitionsInOrderIncludingShortFinalPartition(): void
    {
        $result = $this->tester->run(['numbers' => '3,0,-2,3,5', 'partition-size' => '2']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertSame(
            "List: [3, 0, -2, 3, 5]\n"
            . "Partition size: 2\n\n"
            . "Partition 1: [3, 0]\n"
            . "Partition 2: [-2, 3]\n"
            . "Partition 3: [5]\n",
            $result->getDisplay(),
        );
    }

    public function testPromptsForBothArgumentsAndRetriesInvalidAnswers(): void
    {
        $result = $this->tester->run(interactiveInputs: ['1,,3', '1,2,3', '0', '2']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertSame(2, substr_count($result->getDisplay(), 'Which list'));
        self::assertSame(2, substr_count($result->getDisplay(), 'How many integers per partition'));
        self::assertStringEndsWith("Partition 1: [1, 2]\nPartition 2: [3]\n", $result->getDisplay());
    }

    public function testPromptsOnlyForMissingPartitionSize(): void
    {
        $result = $this->tester->run(['numbers' => '4,5'], interactiveInputs: ['2']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringNotContainsString('Which list', $result->getDisplay());
        self::assertStringContainsString('How many integers per partition', $result->getDisplay());
        self::assertStringEndsWith("Partition 1: [4, 5]\n", $result->getDisplay());
    }

    public function testMissingArgumentsAreRejectedWithoutInteraction(): void
    {
        $result = $this->tester->run(interactive: false);

        self::assertSame(Command::INVALID, $result->statusCode);
        self::assertStringContainsString('Both numbers and partition-size are required.', $result->getDisplay());
    }

    public function testSizeOnePrintsEachIntegerInItsOwnPartition(): void
    {
        $result = $this->tester->run(['numbers' => '4,5', 'partition-size' => '1']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringEndsWith("Partition 1: [4]\nPartition 2: [5]\n", $result->getDisplay());
    }

    public function testSizeLargerThanListPrintsOnePartition(): void
    {
        $result = $this->tester->run(['numbers' => '4,5', 'partition-size' => '3']);

        self::assertSame(Command::SUCCESS, $result->statusCode);
        self::assertStringEndsWith("Partition 1: [4, 5]\n", $result->getDisplay());
    }

    #[DataProvider('invalidArguments')]
    public function testRejectsInvalidInputBeforePrintingList(string $numbers, string $partitionSize): void
    {
        $result = $this->tester->run(['numbers' => $numbers, 'partition-size' => $partitionSize]);

        self::assertSame(Command::INVALID, $result->statusCode);
        self::assertStringNotContainsString('List:', $result->getDisplay());
    }

    public static function invalidArguments(): iterable
    {
        yield 'empty entry' => ['1,,3', '2'];
        yield 'non-integer entry' => ['1,abc', '2'];
        yield 'zero size' => ['1,2', '0'];
        yield 'negative size' => ['1,2', '-1'];
        yield 'fractional size' => ['1,2', '1.5'];
    }
}
