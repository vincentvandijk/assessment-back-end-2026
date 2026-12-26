<?php

declare(strict_types=1);

namespace App\Resident\Infrastructure\Repository;

use App\Resident\Domain\Exception\ResidentNotFound;
use App\Resident\Domain\Model\Resident;
use App\Resident\Domain\Repository\ResidentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineResidentRepository implements ResidentRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /** @throws ORMException */
    public function get(UuidV7 $id): Resident
    {
        return $this->entityManager->find(Resident::class, (string) $id) ?? throw new ResidentNotFound($id);
    }

    /** @throws InvalidArgumentException */
    public function add(Resident $resident): void
    {
        if ($this->entityManager->contains($resident)) {
            throw new InvalidArgumentException('Only new residents can be added.');
        }

        $this->entityManager->persist($resident);
    }

    /** @throws InvalidArgumentException */
    public function remove(Resident $resident): void
    {
        if (!$this->entityManager->contains($resident)) {
            throw new InvalidArgumentException('The resident must be managed by this entity manager.');
        }

        $this->entityManager->remove($resident);
    }
}
