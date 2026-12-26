<?php

declare(strict_types=1);

namespace App\Decision\Infrastructure\Repository;

use App\Decision\Domain\Exception\DecisionNotFound;
use App\Decision\Domain\Model\Decision;
use App\Decision\Domain\Repository\DecisionRepository;
use App\Resident\Domain\Model\Resident;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\NonUniqueResultException;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineDecisionRepository implements DecisionRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /** @throws ORMException */
    public function get(UuidV7 $id): Decision
    {
        return $this->entityManager->find(Decision::class, (string) $id) ?? throw new DecisionNotFound($id);
    }

    /** @throws NonUniqueResultException */
    public function findActiveForResident(Resident $resident): ?Decision
    {
        /** @var Decision|null $decision */
        $decision = $this->entityManager->createQueryBuilder()
            ->select('d')
            ->from(Decision::class, 'd')
            ->where('d.resident = :resident')
            ->andWhere('d.createdAt <= :now')
            ->andWhere('d.expiresAt > :now')
            ->andWhere('(d.stoppedAt IS NULL OR d.stoppedAt > :now)')
            ->setParameter('resident', $resident)
            ->setParameter('now', new DateTimeImmutable(), Types::DATETIME_IMMUTABLE)
            ->getQuery()
            ->getOneOrNullResult();

        return $decision;
    }

    /** @throws InvalidArgumentException */
    public function add(Decision $decision): void
    {
        if ($this->entityManager->contains($decision)) {
            throw new InvalidArgumentException('Only new decisions can be added.');
        }

        $this->entityManager->persist($decision);
    }

    /** @throws InvalidArgumentException */
    public function remove(Decision $decision): void
    {
        if (!$this->entityManager->contains($decision)) {
            throw new InvalidArgumentException('The decision must be managed by this entity manager.');
        }

        $this->entityManager->remove($decision);
    }
}
