<?php

declare(strict_types=1);

namespace App\Ride\Infrastructure\Repository;

use App\Ride\Domain\Exception\RideNotFound;
use App\Ride\Domain\Model\Ride;
use App\Ride\Domain\Model\RideStatus;
use App\Ride\Domain\Repository\RideRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineRideRepository implements RideRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /** @throws ORMException */
    public function get(UuidV7 $id, bool $forUpdate = false): Ride
    {
        $lock = $forUpdate ? LockMode::PESSIMISTIC_WRITE : null;

        return $this->entityManager->find(Ride::class, (string) $id, $lock) ?? throw new RideNotFound($id);
    }

    /** @throws InvalidArgumentException */
    public function add(Ride $ride): void
    {
        if ($this->entityManager->contains($ride)) {
            throw new InvalidArgumentException('Only new rides can be added.');
        }

        $this->entityManager->persist($ride);
    }

    /** @throws InvalidArgumentException */
    public function remove(Ride $ride): void
    {
        if (!$this->entityManager->contains($ride)) {
            throw new InvalidArgumentException('The ride must be managed by this entity manager.');
        }

        if ($ride->status() !== RideStatus::Cancelled) {
            throw new InvalidArgumentException('Only cancelled rides can be removed.');
        }

        $this->entityManager->remove($ride);
    }
}
