<?php

declare(strict_types=1);

namespace App\PartitionList\Command;

use InvalidArgumentException;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

use function array_chunk;
use function explode;
use function filter_var;
use function implode;
use function sprintf;

#[AsCommand(
    name: 'app:partition-list:print',
    description: 'Splits a list of integers into partitions of the requested size and prints each partition.',
)]
final class PartitionListCommand
{
    public function __invoke(
        SymfonyStyle $io,
        #[Argument(description: 'A comma-separated list of integers, e.g. 1,2,3.')]
        ?string $numbers = null,
        #[Argument(description: 'The maximum number of integers per partition. Must be at least 1.')]
        ?string $partitionSize = null,
    ): int {
        try {
            $integers = $numbers !== null
                ? $this->parseNumbers($numbers)
                : $io->ask(
                    'Which list should be partitioned? Enter comma-separated integers (e.g. 1,2,3,4,5)',
                    validator: $this->parseNumbers(...),
                );

            $partitionSize = $partitionSize !== null
                ? $this->validatePartitionSize($partitionSize)
                : $io->ask(
                    'How many integers per partition? Enter a whole number greater than zero',
                    validator: $this->validatePartitionSize(...),
                );
        } catch (InvalidArgumentException $exception) {
            $io->error($exception->getMessage());

            return Command::INVALID;
        }

        if ($integers === null || $partitionSize === null) {
            $io->error('Both numbers and partition-size are required.');

            return Command::INVALID;
        }

        $io->writeln(sprintf('List: [%s]', implode(', ', $integers)));
        $io->writeln(sprintf('Partition size: %d', $partitionSize));
        $io->newLine();

        foreach (array_chunk($integers, $partitionSize) as $index => $partition) {
            $io->writeln(sprintf('Partition %d: [%s]', $index + 1, implode(', ', $partition)));
        }

        return Command::SUCCESS;
    }

    /** @return list<int> */
    private function parseNumbers(?string $numbers): array
    {
        $integers = [];
        foreach (explode(',', $numbers ?? '') as $number) {
            $integer = filter_var($number, FILTER_VALIDATE_INT);

            if (false === $integer) {
                throw new InvalidArgumentException('The numbers argument must be a comma-separated list of integers.');
            }

            $integers[] = $integer;
        }

        return $integers;
    }

    private function validatePartitionSize(?string $partitionSize): int
    {
        $partitionSize = filter_var($partitionSize, FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => 1,
            ],
        ]);

        if (false === $partitionSize) {
            throw new InvalidArgumentException('The partition-size argument must be an integer greater than or equal to 1.');
        }

        return $partitionSize;
    }
}
