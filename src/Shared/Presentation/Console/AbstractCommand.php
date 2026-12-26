<?php

declare(strict_types=1);

namespace App\Shared\Presentation\Console;

use InvalidArgumentException;
use Symfony\Component\Console\Style\SymfonyStyle;

use function is_string;

abstract class AbstractCommand
{
    /**
     * @template T
     * @param callable(?string): T $validator
     *
     * @return ($default is null ? T|null : T)
     * @throws InvalidArgumentException If a supplied argument is invalid.
     */
    protected function resolveArgument(
        SymfonyStyle $io,
        ?string $value,
        string $question,
        callable $validator,
        ?string $default = null,
    ): mixed {
        if ($value !== null) {
            return $validator($value);
        }

        return $io->ask(
            $question,
            $default,
            // Symfony expects a callback accepting mixed, so narrow the answer to string|null for our validators.
            static fn (mixed $answer) => $validator(is_string($answer) ? $answer : null),
        );
    }
}
