<?php

declare(strict_types=1);

namespace App\Geography\Infrastructure\Repository;

use App\Geography\Domain\Exception\ZoneNotFound;
use App\Geography\Domain\Model\Zone;
use App\Geography\Domain\Repository\ZoneRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineZoneRepository implements ZoneRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /** @throws ORMException */
    public function get(UuidV7 $id): Zone
    {
        return $this->entityManager->find(Zone::class, (string) $id) ?? throw new ZoneNotFound($id);
    }

    /** @throws InvalidArgumentException */
    public function add(Zone $zone): void
    {
        if ($this->entityManager->contains($zone)) {
            throw new InvalidArgumentException('Only new zones can be added.');
        }

        $this->entityManager->persist($zone);
    }

    /** @throws InvalidArgumentException */
    public function remove(Zone $zone): void
    {
        if (!$this->entityManager->contains($zone)) {
            throw new InvalidArgumentException('The zone must be managed by this entity manager.');
        }

        $this->entityManager->remove($zone);
    }
}
