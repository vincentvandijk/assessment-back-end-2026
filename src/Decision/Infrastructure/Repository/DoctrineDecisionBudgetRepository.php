<?php

declare(strict_types=1);

namespace App\Decision\Infrastructure\Repository;

use App\Decision\Domain\Exception\DecisionBudgetNotFound;
use App\Decision\Domain\Model\Decision;
use App\Decision\Domain\Model\DecisionBudget;
use App\Decision\Domain\Repository\DecisionBudgetRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\Query;
use InvalidArgumentException;
use Symfony\Component\Uid\UuidV7;

final readonly class DoctrineDecisionBudgetRepository implements DecisionBudgetRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /**
     * @throws OptimisticLockException
     * @throws ORMException
     */
    public function get(UuidV7 $id, bool $forUpdate = false): DecisionBudget
    {
        $lock = $forUpdate ? LockMode::PESSIMISTIC_WRITE : null;

        return $this->entityManager->find(DecisionBudget::class, (string) $id, $lock)
            ?? throw new DecisionBudgetNotFound($id);
    }

    public function findForYear(Decision $decision, int $year, bool $forUpdate = false): ?DecisionBudget
    {
        $query = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(DecisionBudget::class, 'b')
            ->where('b.decision = :decision AND b.year = :year')
            ->setParameter('decision', $decision)
            ->setParameter('year', $year)
            ->getQuery();

        if ($forUpdate) {
            $query->setLockMode(LockMode::PESSIMISTIC_WRITE);
            $query->setHint(Query::HINT_REFRESH, true);
        }

        /** @var DecisionBudget|null $budget */
        $budget = $query->getOneOrNullResult();

        return $budget;
    }

    public function add(DecisionBudget $budget): void
    {
        if ($this->entityManager->contains($budget)) {
            throw new InvalidArgumentException('Only new decision budgets can be added.');
        }

        $this->entityManager->persist($budget);
    }
}
