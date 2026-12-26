<?php

declare(strict_types=1);

namespace App\Decision\Domain\Exception;

use RuntimeException;
use Symfony\Component\Uid\UuidV7;

final class DecisionBudgetNotFound extends RuntimeException
{
    public function __construct(UuidV7 $id)
    {
        parent::__construct(sprintf('Decision budget with ID %s was not found.', $id));
    }
}
