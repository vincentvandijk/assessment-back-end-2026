<?php

declare(strict_types=1);

namespace App\Geography\Infrastructure\Repository;

use App\Geography\Domain\Exception\MunicipalityNotFound;
use App\Geography\Domain\Model\Municipality;
use App\Geography\Domain\Repository\MunicipalityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineMunicipalityRepository implements MunicipalityRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /** @throws ORMException */
    public function get(UuidV7 $id): Municipality
    {
        return $this->entityManager->find(Municipality::class, (string) $id) ?? throw new MunicipalityNotFound($id);
    }

    /** @throws InvalidArgumentException */
    public function add(Municipality $municipality): void
    {
        if ($this->entityManager->contains($municipality)) {
            throw new InvalidArgumentException('Only new municipalities can be added.');
        }

        $this->entityManager->persist($municipality);
    }

    /** @throws InvalidArgumentException */
    public function remove(Municipality $municipality): void
    {
        if (!$this->entityManager->contains($municipality)) {
            throw new InvalidArgumentException('The municipality must be managed by this entity manager.');
        }

        $this->entityManager->remove($municipality);
    }
}
