<?php

declare(strict_types=1);

namespace App\Decision\Api\Exception;

use DomainException;

final class NoActiveDecision extends DomainException
{
}
