<?php

declare(strict_types=1);

namespace App\Geography\Infrastructure\Repository;

use App\Geography\Domain\Exception\CityNotFound;
use App\Geography\Domain\Model\City;
use App\Geography\Domain\Repository\CityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineCityRepository implements CityRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /** @throws ORMException */
    public function get(UuidV7 $id): City
    {
        return $this->entityManager->find(City::class, (string) $id) ?? throw new CityNotFound($id);
    }

    /** @throws InvalidArgumentException */
    public function add(City $city): void
    {
        if ($this->entityManager->contains($city)) {
            throw new InvalidArgumentException('Only new cities can be added.');
        }

        $this->entityManager->persist($city);
    }

    /** @throws InvalidArgumentException */
    public function remove(City $city): void
    {
        if (!$this->entityManager->contains($city)) {
            throw new InvalidArgumentException('The city must be managed by this entity manager.');
        }

        $this->entityManager->remove($city);
    }
}
