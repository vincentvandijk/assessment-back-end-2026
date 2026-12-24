<?php

declare(strict_types=1);

namespace App\FizzBuzz\Presentation\Console;

use RuntimeException;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

use function filter_var;
use function sprintf;

#[AsCommand(name: 'app:fizz-buzz:print', description: 'Prints FizzBuzz steps for an inclusive range.')]
final class FizzBuzzCommand
{
    /**
     * Prints FizzBuzz steps for an inclusive range, prompting for missing bounds.
     *
     * @throws RuntimeException If a supplied argument is not a positive integer.
     */
    public function __invoke(
        SymfonyStyle $io,
        #[Argument(description: 'The first step in the range.')]
        ?string $from = null,
        #[Argument(description: 'The last step in the range.')]
        ?string $to = null,
    ): int {
        $from = $from !== null
            ? $this->validatePositiveInt($from)
            : $io->ask(
                'What is the first step (positive number)?',
                '1',
                $this->validatePositiveInt(...),
            );

        $to = $to !== null
            ? $this->validatePositiveInt($to)
            : $io->ask(
                'What is the last step (positive number)?',
                '25',
                $this->validatePositiveInt(...),
            );

        if ($from >= $to) {
            $io->error(sprintf('The last step (%d) must be greater than the first step (%d).', $to, $from));

            return Command::FAILURE;
        }

        $io->writeln(sprintf('Iterating from step %d till %d.', $from, $to));

        for ($i = $from ; $i <= $to ; $i++) {
            $io->writeln(sprintf('Step %d: %s', $i, $this->fizzBuzz($i)));
        }

        return Command::SUCCESS;
    }

    /**
     * Converts a command argument or prompt response to a positive integer.
     *
     * @throws RuntimeException If the input is missing or is not a positive integer.
     */
    private function validatePositiveInt(?string $value): int
    {
        $number = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => 1,
            ],
        ]);

        if (false === $number) {
            throw new RuntimeException('Please enter a positive whole number.');
        }

        return $number;
    }

    /**
     * Returns "Fizz" for multiples of 3, "Buzz" for multiples of 5, and "FizzBuzz" for multiples of both. Returns an
     * empty string for all other numbers.
     */
    private function fizzBuzz(int $number): string
    {
        $result = '';

        if ($number % 3 === 0) {
            $result .= 'Fizz';
        }

        if ($number % 5 === 0) {
            $result .= 'Buzz';
        }

        return $result;
    }
}
