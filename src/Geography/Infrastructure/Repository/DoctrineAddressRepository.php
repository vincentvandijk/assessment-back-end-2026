<?php

declare(strict_types=1);

namespace App\Geography\Infrastructure\Repository;

use App\Geography\Domain\Exception\AddressNotFound;
use App\Geography\Domain\Model\Address;
use App\Geography\Domain\Repository\AddressRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineAddressRepository implements AddressRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /** @throws ORMException */
    public function get(UuidV7 $id): Address
    {
        return $this->entityManager->find(Address::class, (string) $id) ?? throw new AddressNotFound($id);
    }

    /** @throws InvalidArgumentException */
    public function add(Address $address): void
    {
        if ($this->entityManager->contains($address)) {
            throw new InvalidArgumentException('Only new addresses can be added.');
        }

        $this->entityManager->persist($address);
    }

    /** @throws InvalidArgumentException */
    public function remove(Address $address): void
    {
        if (!$this->entityManager->contains($address)) {
            throw new InvalidArgumentException('The address must be managed by this entity manager.');
        }

        $this->entityManager->remove($address);
    }
}
