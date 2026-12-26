<?php

declare(strict_types=1);

namespace App\Shared\Application;

interface UnitOfWork
{
    /**
     * @template T
     * @param callable(): T $operation
     * @return T
     */
    public function transactional(callable $operation): mixed;

    public function flush(): void;
}
