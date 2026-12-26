<?php

declare(strict_types=1);

namespace App\Decision\Infrastructure\Repository;

use App\Decision\Domain\Exception\DecisionNotFound;
use App\Decision\Domain\Model\Decision;
use App\Decision\Domain\Model\DecisionBudget;
use App\Decision\Domain\Repository\DecisionRepository;
use DateTimeImmutable;
use Doctrine\DBAL\LockMode;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\QueryBuilder;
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
    public function findActiveForResident(
        UuidV7 $residentId,
        bool $forUpdate = false,
        ?DateTimeImmutable $now = null,
    ): ?Decision {
        $query = $this->entityManager->createQueryBuilder()
            ->select('d')
            ->from(Decision::class, 'd')
            ->where('d.residentId = :residentId')
            ->setParameter('residentId', (string) $residentId, Types::GUID);

        $query = $this->activeAt($query, $now ?? new DateTimeImmutable())->getQuery();

        if ($forUpdate) {
            $query->setLockMode(LockMode::PESSIMISTIC_WRITE);
        }

        /** @var Decision|null $decision */
        $decision = $query->getOneOrNullResult();

        return $decision;
    }

    public function findActiveWithoutBudgetForUpdate(DateTimeImmutable $now, int $limit): array
    {
        $query = $this->entityManager->createQueryBuilder()
            ->select('d')
            ->from(Decision::class, 'd')
            ->leftJoin(DecisionBudget::class, 'b', 'ON', 'b.decision = d AND b.year = :year')
            ->where('b.id IS NULL')
            ->setParameter('year', (int) $now->format('Y'), Types::INTEGER)
            ->orderBy('d.id')
            ->setMaxResults($limit);

        /** @var list<Decision> $decisions */
        $decisions = $this->activeAt($query, $now)->getQuery()
            ->setLockMode(LockMode::PESSIMISTIC_WRITE)
            ->getResult();

        return $decisions;
    }

    private function activeAt(QueryBuilder $query, DateTimeImmutable $now): QueryBuilder
    {
        return $query
            ->andWhere('d.createdAt <= :now')
            ->andWhere('d.expiresAt > :now')
            ->andWhere('(d.stoppedAt IS NULL OR d.stoppedAt > :now)')
            ->setParameter('now', $now, Types::DATETIME_IMMUTABLE);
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
