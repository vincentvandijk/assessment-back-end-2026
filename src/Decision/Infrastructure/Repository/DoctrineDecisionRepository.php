<?php

declare(strict_types=1);

namespace App\Decision\Infrastructure\Repository;

use App\Decision\Domain\Exception\DecisionNotFound;
use App\Decision\Domain\Model\Decision;
use App\Decision\Domain\Repository\DecisionRepository;
use DateTimeImmutable;
use Doctrine\DBAL\LockMode;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\Query;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineDecisionRepository implements DecisionRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /** @throws ORMException */
    public function get(UuidV7 $id, bool $forUpdate = false): Decision
    {
        $lock = $forUpdate ? LockMode::PESSIMISTIC_WRITE : null;

        return $this->entityManager->find(Decision::class, (string) $id, $lock) ?? throw new DecisionNotFound($id);
    }

    /** @throws NonUniqueResultException */
    public function findActiveForResident(UuidV7 $residentId, bool $forUpdate = false): ?Decision
    {
        $query = $this->entityManager->createQueryBuilder()
            ->select('d')
            ->from(Decision::class, 'd')
            ->where('d.residentId = :residentId')
            ->andWhere('d.createdAt <= :now')
            ->andWhere('d.expiresAt > :now')
            ->andWhere('(d.stoppedAt IS NULL OR d.stoppedAt > :now)')
            ->setParameter('residentId', (string) $residentId, Types::GUID)
            ->setParameter('now', new DateTimeImmutable(), Types::DATETIME_IMMUTABLE)
            ->getQuery();

        if ($forUpdate) {
            $query->setLockMode(LockMode::PESSIMISTIC_WRITE);
            $query->setHint(Query::HINT_REFRESH, true);
        }

        /** @var Decision|null $decision */
        $decision = $query->getOneOrNullResult();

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
