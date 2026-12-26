<?php

declare(strict_types=1);

namespace App\Shared\Presentation\Console;

use InvalidArgumentException;
use Symfony\Component\Console\Style\SymfonyStyle;

use function is_string;

abstract class AbstractCommand
{
    /**
     * Validates a supplied argument or prompts the user when it is omitted. Invalid interactive answers trigger
     * another prompt. In non-interactive mode, an omitted argument uses the validated default or returns null if none
     * is set.
     *
     * @template TValue
     * @param callable(?string): TValue $validator
     *
     * @return ($default is null ? TValue|null : TValue)
     * @throws InvalidArgumentException If a supplied argument or non-interactive default is invalid.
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
