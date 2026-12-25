<?php

declare(strict_types=1);

namespace App\FizzBuzz\Command;

use InvalidArgumentException;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

use function filter_var;
use function max;
use function sprintf;

#[AsCommand(
    name: 'app:fizz-buzz:print',
    description: 'Prints FizzBuzz for a range of steps, including the first and last.')]
final class FizzBuzzCommand
{
    /**
     * Prints FizzBuzz steps for an inclusive range, prompting for missing bounds.
     */
    public function __invoke(
        SymfonyStyle $io,
        #[Argument(description: 'The first step must be a whole number greater than zero.')]
        ?string $from = null,
        #[Argument(description: 'The last step must be a whole number greater than the first step.')]
        ?string $to = null,
    ): int {
        try {
            $from = $from !== null
                ? $this->validatePositiveInt($from)
                : $io->ask(
                    'What is the first step? Enter a whole number greater than zero.',
                    '1',
                    $this->validatePositiveInt(...),
                );

            $to = $to !== null
                ? $this->validatePositiveInt($to)
                : $io->ask(
                    sprintf('What is the last step? Enter a whole number greater than %d.', $from),
                    (string) max(25, $from + 1),
                    $this->validatePositiveInt(...),
                );
        } catch (InvalidArgumentException $exception) {
            $io->error($exception->getMessage());

            return Command::INVALID;
        }

        if ($from >= $to) {
            $io->error(sprintf('The last step (%d) must be greater than the first step (%d).', $to, $from));

            return Command::INVALID;
        }

        $io->writeln(sprintf('From: %d', $from));
        $io->writeln(sprintf('To: %d', $to));
        $io->newLine();

        for ($i = $from ; $i <= $to ; $i++) {
            $io->writeln(sprintf('Step %d: %s', $i, $this->fizzBuzz($i)));
        }

        return Command::SUCCESS;
    }

    /**
     * Converts a command argument or prompt response to a positive integer.
     *
     * @throws InvalidArgumentException If the input is missing or is not a positive integer.
     */
    private function validatePositiveInt(?string $value): int
    {
        $number = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => 1,
            ],
        ]);

        if (false === $number) {
            throw new InvalidArgumentException('Please enter a positive whole number.');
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
