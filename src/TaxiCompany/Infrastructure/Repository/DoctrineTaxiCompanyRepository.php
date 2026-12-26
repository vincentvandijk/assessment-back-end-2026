<?php

declare(strict_types=1);

namespace App\TaxiCompany\Infrastructure\Repository;

use App\TaxiCompany\Domain\Exception\TaxiCompanyNotFound;
use App\TaxiCompany\Domain\Model\TaxiCompany;
use App\TaxiCompany\Domain\Repository\TaxiCompanyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineTaxiCompanyRepository implements TaxiCompanyRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /** @throws ORMException */
    public function get(UuidV7 $id): TaxiCompany
    {
        return $this->entityManager->find(TaxiCompany::class, (string) $id) ?? throw new TaxiCompanyNotFound($id);
    }

    /** @throws InvalidArgumentException */
    public function add(TaxiCompany $taxiCompany): void
    {
        if ($this->entityManager->contains($taxiCompany)) {
            throw new InvalidArgumentException('Only new taxi companies can be added.');
        }

        $this->entityManager->persist($taxiCompany);
    }

    /** @throws InvalidArgumentException */
    public function remove(TaxiCompany $taxiCompany): void
    {
        if (!$this->entityManager->contains($taxiCompany)) {
            throw new InvalidArgumentException('The taxi company must be managed by this entity manager.');
        }

        $this->entityManager->remove($taxiCompany);
    }
}
